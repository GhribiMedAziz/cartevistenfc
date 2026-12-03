<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ScanAction;
use App\Enums\ScanSource;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class StatsController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->company;
        [$days, $profileId, $source] = $this->parseFilters($request, $company);

        $baseQuery = $this->filteredScansQuery($company, $days, $profileId, $source);

        $totalScans = (clone $baseQuery)->count();

        // Agrégation par jour (compatible MySQL et SQLite)
        $rawDaily = (clone $baseQuery)
            ->selectRaw('DATE(scans.created_at) as scan_date, COUNT(*) as total')
            ->groupBy('scan_date')
            ->orderBy('scan_date')
            ->pluck('total', 'scan_date');

        $dailySeries = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->toDateString();
            $dailySeries[] = [
                'date' => $key,
                'label' => $date->format('d/m'),
                'count' => (int) ($rawDaily[$key] ?? 0),
            ];
        }

        $byAction = (clone $baseQuery)
            ->selectRaw('action, COUNT(*) as total')
            ->groupBy('action')
            ->pluck('total', 'action')
            ->toArray();

        $bySource = (clone $baseQuery)
            ->selectRaw('source, COUNT(*) as total')
            ->groupBy('source')
            ->pluck('total', 'source')
            ->toArray();

        $byDevice = (clone $baseQuery)
            ->selectRaw('device_type, COUNT(*) as total')
            ->groupBy('device_type')
            ->pluck('total', 'device_type')
            ->toArray();

        $recentScans = (clone $baseQuery)
            ->with('profile')
            ->orderByDesc('scans.created_at')
            ->limit(25)
            ->get();

        $employees = $company->profiles()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name']);

        return view('admin.stats.index', compact(
            'company',
            'days',
            'profileId',
            'source',
            'totalScans',
            'dailySeries',
            'byAction',
            'bySource',
            'byDevice',
            'recentScans',
            'employees'
        ));
    }

    public function exportCsv(Request $request): Response
    {
        $company = $request->user()->company;
        [$days, $profileId, $source] = $this->parseFilters($request, $company);

        $scans = $this->filteredScansQuery($company, $days, $profileId, $source)
            ->with('profile')
            ->orderByDesc('scans.created_at')
            ->get();

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'Date',
            'Employé',
            'Poste',
            'Source',
            'Action',
            'Appareil',
        ], ';');

        foreach ($scans as $scan) {
            fputcsv($handle, [
                $scan->created_at?->format('Y-m-d H:i:s') ?? '',
                $scan->profile?->full_name ?? '',
                $scan->profile?->job_title ?? '',
                $scan->source instanceof ScanSource ? $scan->source->label() : (string) $scan->source,
                $scan->action instanceof ScanAction ? $scan->action->label() : (string) $scan->action,
                $scan->device_type,
            ], ';');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv !== false ? $csv : '', 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="statistiques-'.$company->slug.'-'.$days.'j.csv"',
        ]);
    }

    /**
     * @return array{0: int, 1: ?int, 2: ?string}
     */
    private function parseFilters(Request $request, Company $company): array
    {
        $days = (int) $request->query('period', 30);
        if (! in_array($days, [7, 30, 90], true)) {
            $days = 30;
        }

        $rawProfileId = $request->query('profile_id');
        $profileId = null;
        if (is_numeric($rawProfileId)) {
            $exists = $company->profiles()->where('id', (int) $rawProfileId)->exists();
            if ($exists) {
                $profileId = (int) $rawProfileId;
            }
        }

        $rawSource = $request->query('source');
        $source = is_string($rawSource) && in_array($rawSource, array_column(ScanSource::cases(), 'value'), true)
            ? $rawSource
            : null;

        return [$days, $profileId, $source];
    }

    private function filteredScansQuery(Company $company, int $days, ?int $profileId, ?string $source)
    {
        return $company->scans()
            ->where('scans.created_at', '>=', Carbon::today()->subDays($days - 1))
            ->when($profileId !== null, fn ($q) => $q->where('scans.profile_id', $profileId))
            ->when($source !== null, fn ($q) => $q->where('scans.source', $source));
    }
}
