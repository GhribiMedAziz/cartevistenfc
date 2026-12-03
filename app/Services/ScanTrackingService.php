<?php

namespace App\Services;

use App\Enums\ScanAction;
use App\Enums\ScanSource;
use App\Models\Profile;
use App\Models\Scan;
use Illuminate\Http\Request;

class ScanTrackingService
{
    public function record(Profile $profile, Request $request, ScanAction $action = ScanAction::VIEW): Scan
    {
        $source = $this->resolveSource($request->query('s', $request->input('source')));
        $userAgent = (string) $request->userAgent();

        return Scan::query()->create([
            'profile_id' => $profile->id,
            'source' => $source,
            'action' => $action,
            'user_agent' => $userAgent !== '' ? mb_substr($userAgent, 0, 512) : null,
            'device_type' => $this->detectDeviceType($userAgent),
            'country' => null,
            'created_at' => now(),
        ]);
    }

    public function resolveSource(mixed $rawSource): ScanSource
    {
        if (! is_string($rawSource)) {
            return ScanSource::LINK;
        }

        return ScanSource::tryFrom(strtolower(trim($rawSource))) ?? ScanSource::LINK;
    }

    public function detectDeviceType(string $userAgent): string
    {
        $ua = strtolower($userAgent);

        if ($ua === '') {
            return 'other';
        }

        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet') || (str_contains($ua, 'android') && ! str_contains($ua, 'mobile'))) {
            return 'tablet';
        }

        if (str_contains($ua, 'mobile') || str_contains($ua, 'iphone') || str_contains($ua, 'android')) {
            return 'mobile';
        }

        if (str_contains($ua, 'windows') || str_contains($ua, 'macintosh') || str_contains($ua, 'linux')) {
            return 'desktop';
        }

        return 'other';
    }
}
