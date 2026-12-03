<?php

namespace App\Http\Controllers;

use App\Enums\ScanAction;
use App\Models\Profile;
use App\Services\ColorContrastService;
use App\Services\ScanTrackingService;
use App\Services\VCardService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class PublicProfileController extends Controller
{
    private const SUPPORTED_LOCALES = ['fr', 'ar', 'en'];

    public function __construct(
        private readonly ColorContrastService $contrastService,
        private readonly VCardService $vCardService,
        private readonly ScanTrackingService $scanTrackingService,
    ) {}

    public function show(Request $request, string $slug): Response
    {
        $profile = Profile::with(['company', 'cards'])
            ->where('slug', $slug)
            ->first();

        if (! $profile || ! $profile->isAccessible()) {
            $locale = $this->resolveLocale($request, $profile?->language);
            app()->setLocale($locale);

            return response()->view('public.unavailable', [
                'locale' => $locale,
                'isRtl' => $locale === 'ar',
            ], 404);
        }

        $locale = $this->resolveLocale($request, $profile->language);
        app()->setLocale($locale);

        $this->scanTrackingService->record($profile, $request, ScanAction::VIEW);

        $themeVars = $this->contrastService->resolveThemeVariables($profile->company);
        $source = $this->scanTrackingService->resolveSource($request->query('s'))->value;

        return response()->view('public.profile', [
            'profile' => $profile,
            'company' => $profile->company,
            'themeVars' => $themeVars,
            'locale' => $locale,
            'isRtl' => $locale === 'ar',
            'source' => $source,
        ]);
    }

    public function vcard(Request $request, string $slug): Response
    {
        $profile = Profile::with(['company', 'cards'])
            ->where('slug', $slug)
            ->first();

        if (! $profile || ! $profile->isAccessible()) {
            abort(404);
        }

        $this->scanTrackingService->record($profile, $request, ScanAction::SAVE_CONTACT);

        $vcfContent = $this->vCardService->generate($profile);
        $filename = $profile->slug.'.vcf';

        return response($vcfContent, 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function track(Request $request, string $slug): Response
    {
        $profile = Profile::with(['company', 'cards'])
            ->where('slug', $slug)
            ->first();

        if (! $profile || ! $profile->isAccessible()) {
            return response()->noContent(404);
        }

        $validated = $request->validate([
            'action' => ['required', 'string', Rule::in([
                ScanAction::CALL->value,
                ScanAction::EMAIL->value,
                ScanAction::WHATSAPP->value,
                ScanAction::WEBSITE->value,
                ScanAction::DIRECTIONS->value,
            ])],
            'source' => ['nullable', 'string', 'max:10'],
        ]);

        $action = ScanAction::from($validated['action']);
        $this->scanTrackingService->record($profile, $request, $action);

        return response()->noContent();
    }

    private function resolveLocale(Request $request, ?string $profileLanguage): string
    {
        $requested = $request->query('lang');
        if (is_string($requested) && in_array($requested, self::SUPPORTED_LOCALES, true)) {
            return $requested;
        }

        if (is_string($profileLanguage) && in_array($profileLanguage, self::SUPPORTED_LOCALES, true)) {
            return $profileLanguage;
        }

        return 'fr';
    }
}
