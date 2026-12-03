<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ScanAction;
use App\Enums\ScanSource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $company = $request->user()->company;

        $employeesCount = $company->profiles()->count();
        $activeEmployeesCount = $company->profiles()->where('is_active', true)->count();

        $scans7d = $company->scans()
            ->where('scans.created_at', '>=', now()->subDays(7))
            ->count();

        $scans30d = $company->scans()
            ->where('scans.created_at', '>=', now()->subDays(30))
            ->count();

        $saves30d = $company->scans()
            ->where('scans.created_at', '>=', now()->subDays(30))
            ->where('scans.action', ScanAction::SAVE_CONTACT->value)
            ->count();

        $sourceCounts = $company->scans()
            ->where('scans.created_at', '>=', now()->subDays(30))
            ->selectRaw('source, COUNT(*) as total')
            ->groupBy('source')
            ->pluck('total', 'source');

        $nfcCount = (int) ($sourceCounts[ScanSource::NFC->value] ?? 0);
        $qrCount = (int) ($sourceCounts[ScanSource::QR->value] ?? 0);
        $linkCount = (int) ($sourceCounts[ScanSource::LINK->value] ?? 0);

        $topProfiles = $company->profiles()
            ->withCount(['scans' => fn ($q) => $q->where('created_at', '>=', now()->subDays(30))])
            ->orderByDesc('scans_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'company',
            'employeesCount',
            'activeEmployeesCount',
            'scans7d',
            'scans30d',
            'saves30d',
            'nfcCount',
            'qrCount',
            'linkCount',
            'topProfiles'
        ));
    }
}
