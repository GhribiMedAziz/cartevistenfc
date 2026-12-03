<?php

namespace Tests\Unit;

use App\Models\Company;
use App\Services\ColorContrastService;
use PHPUnit\Framework\TestCase;

class ColorContrastServiceTest extends TestCase
{
    public function test_mhirsi_palette_passes_wcag_aa_and_never_uses_yellow_on_white(): void
    {
        $service = new ColorContrastService();
        $company = new Company([
            'primary_color' => '#3B1B8F',
            'accent_color' => '#FFF000',
            'dark_color' => '#000000',
            'light_color' => '#FFFFFF',
        ]);

        $vars = $service->resolveThemeVariables($company);

        $this->assertSame('#FFFFFF', $vars['--brand-on-primary']);
        $this->assertSame('#FFF000', $vars['--brand-accent-on-primary']);
        $this->assertSame('#3B1B8F', $vars['--brand-on-accent']);
        $this->assertNotSame('#FFF000', $vars['--brand-on-light']);
        $this->assertNotSame('#FFF000', $vars['--brand-primary-on-light']);
        $this->assertGreaterThanOrEqual(4.5, $service->contrastRatio($vars['--brand-light'], $vars['--brand-on-light']));
    }

    public function test_arbitrary_light_primary_falls_back_to_readable_dark_text(): void
    {
        $service = new ColorContrastService();
        $company = new Company([
            'primary_color' => '#E2E8F0',
            'accent_color' => '#FEF08A',
            'dark_color' => '#0F172A',
            'light_color' => '#FFFFFF',
        ]);

        $vars = $service->resolveThemeVariables($company);

        $this->assertGreaterThanOrEqual(4.5, $service->contrastRatio($vars['--brand-primary'], $vars['--brand-on-primary']));
        $this->assertGreaterThanOrEqual(4.5, $service->contrastRatio($vars['--brand-accent'], $vars['--brand-on-accent']));
    }
}
