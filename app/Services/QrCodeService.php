<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Profile;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use RuntimeException;
use ZipArchive;

class QrCodeService
{
    public function __construct(
        private readonly ColorContrastService $contrastService,
    ) {}

    public function qrUrl(Profile $profile): string
    {
        return route('public.profile', ['slug' => $profile->slug, 's' => 'qr']);
    }

    public function nfcUrl(Profile $profile): string
    {
        return route('public.profile', ['slug' => $profile->slug, 's' => 'nfc']);
    }

    /**
     * Génère un QR code SVG vectoriel (idéal pour l'impression PVC).
     * Utilise toujours une couleur très foncée sur fond blanc pur pour garantir un scan fiable.
     */
    public function generateSvg(Profile $profile, int $size = 400, bool $useBrandDark = false): string
    {
        $qrCode = $this->buildQrCode($profile, $size, $useBrandDark);

        return (new SvgWriter())->write($qrCode)->getString();
    }

    /**
     * Génère un QR code PNG haute résolution (par défaut 1000x1000 px).
     */
    public function generatePng(Profile $profile, int $size = 1000, bool $useBrandDark = false): string
    {
        $qrCode = $this->buildQrCode($profile, $size, $useBrandDark);

        return (new PngWriter())->write($qrCode)->getString();
    }

    /**
     * Génère une archive ZIP temporaire contenant tous les QR codes (SVG + PNG) et le CSV NFC.
     */
    public function generateCompanyZip(Company $company, string $format = 'both'): string
    {
        $profiles = $company->profiles()
            ->with('latestCard')
            ->where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $tempDir = storage_path('app/private/tmp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $zipPath = $tempDir.'/qrcodes-'.$company->slug.'-'.uniqid().'.zip';
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Impossible de créer l\'archive ZIP des QR codes.');
        }

        foreach ($profiles as $profile) {
            $baseName = $profile->slug;

            if ($format === 'svg' || $format === 'both') {
                $zip->addFromString("svg/{$baseName}.svg", $this->generateSvg($profile, 500));
            }

            if ($format === 'png' || $format === 'both') {
                $zip->addFromString("png/{$baseName}.png", $this->generatePng($profile, 1000));
            }
        }

        $zip->addFromString('nfc-urls.csv', $this->generateNfcUrlsCsv($company));
        $zip->close();

        return $zipPath;
    }

    /**
     * Génère le CSV UTF-8 (avec BOM Excel) des URLs à encoder dans les puces NFC.
     */
    public function generateNfcUrlsCsv(Company $company): string
    {
        $profiles = $company->profiles()
            ->with('latestCard')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $handle = fopen('php://temp', 'r+');
        // BOM UTF-8 pour ouverture propre dans Microsoft Excel
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'ID',
            'Prénom',
            'Nom',
            'Poste',
            'Email',
            'Slug',
            'Statut Carte',
            'UID NFC',
            'URL NFC (à encoder)',
            'URL QR Code',
        ], ';');

        foreach ($profiles as $profile) {
            fputcsv($handle, [
                $profile->id,
                $profile->first_name,
                $profile->last_name,
                $profile->job_title,
                $profile->email ?? '',
                $profile->slug,
                $profile->latestCard?->status?->label() ?? 'Aucune',
                $profile->latestCard?->uid_nfc ?? '',
                $this->nfcUrl($profile),
                $this->qrUrl($profile),
            ], ';');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv !== false ? $csv : '';
    }

    private function buildQrCode(Profile $profile, int $size, bool $useBrandDark): QrCode
    {
        $foreground = new Color(0, 0, 0);

        if ($useBrandDark && $profile->company?->primary_color) {
            $hex = $this->contrastService->normalizeHex($profile->company->primary_color);
            // N'utiliser la couleur de marque que si elle est suffisamment foncée (contraste >= 7:1 sur blanc)
            if ($this->contrastService->contrastRatio('#FFFFFF', $hex) >= 7.0) {
                $foreground = new Color(
                    (int) hexdec(substr($hex, 1, 2)),
                    (int) hexdec(substr($hex, 3, 2)),
                    (int) hexdec(substr($hex, 5, 2)),
                );
            }
        }

        return new QrCode(
            data: $this->qrUrl($profile),
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Quartile,
            size: $size,
            margin: 24,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: $foreground,
            backgroundColor: new Color(255, 255, 255),
        );
    }
}
