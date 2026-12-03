<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Profile;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class QrCodeController extends Controller
{
    public function __construct(
        private readonly QrCodeService $qrCodeService,
    ) {}

    public function downloadSvg(Request $request, Profile $profile): Response
    {
        $this->authorizeCompanyAccess($request, $profile);

        $svg = $this->qrCodeService->generateSvg(
            $profile,
            500,
            $request->boolean('brand_color')
        );

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="qr-'.$profile->slug.'.svg"',
        ]);
    }

    public function downloadPng(Request $request, Profile $profile): Response
    {
        $this->authorizeCompanyAccess($request, $profile);

        $png = $this->qrCodeService->generatePng(
            $profile,
            1000,
            $request->boolean('brand_color')
        );

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qr-'.$profile->slug.'.png"',
        ]);
    }

    public function exportZip(Request $request): BinaryFileResponse
    {
        $company = $this->resolveCompany($request);
        $format = in_array($request->query('format'), ['svg', 'png', 'both'], true)
            ? (string) $request->query('format')
            : 'both';

        $zipPath = $this->qrCodeService->generateCompanyZip($company, $format);

        return response()
            ->download($zipPath, 'qrcodes-'.$company->slug.'.zip')
            ->deleteFileAfterSend(true);
    }

    public function exportNfcCsv(Request $request): Response
    {
        $company = $this->resolveCompany($request);
        $csv = $this->qrCodeService->generateNfcUrlsCsv($company);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="nfc-urls-'.$company->slug.'.csv"',
        ]);
    }

    private function resolveCompany(Request $request): Company
    {
        $company = $request->user()?->company;
        if (! $company) {
            abort(403);
        }

        return $company;
    }

    private function authorizeCompanyAccess(Request $request, Profile $profile): void
    {
        $company = $this->resolveCompany($request);

        if ($profile->company_id !== $company->id) {
            abort(403);
        }
    }
}
