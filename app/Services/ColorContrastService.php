<?php

namespace App\Services;

use App\Models\Company;

class ColorContrastService
{
    private const WCAG_AA_NORMAL_TEXT = 4.5;
    private const WCAG_AA_LARGE_TEXT = 3.0;

    /**
     * Normalise une couleur hexadécimale au format #RRGGBB.
     */
    public function normalizeHex(string $hex): string
    {
        $clean = ltrim(trim($hex), '#');

        if (strlen($clean) === 3) {
            $clean = $clean[0].$clean[0].$clean[1].$clean[1].$clean[2].$clean[2];
        }

        if (! preg_match('/^[0-9A-Fa-f]{6}$/', $clean)) {
            return '#000000';
        }

        return '#'.strtoupper($clean);
    }

    /**
     * Calcule la luminance relative WCAG 2.1 (entre 0 et 1).
     */
    public function relativeLuminance(string $hex): float
    {
        $hex = $this->normalizeHex($hex);
        $r = hexdec(substr($hex, 1, 2)) / 255;
        $g = hexdec(substr($hex, 3, 2)) / 255;
        $b = hexdec(substr($hex, 5, 2)) / 255;

        $toLinear = static function (float $channel): float {
            return $channel <= 0.03928
                ? $channel / 12.92
                : (($channel + 0.055) / 1.055) ** 2.4;
        };

        return 0.2126 * $toLinear($r)
            + 0.7152 * $toLinear($g)
            + 0.0722 * $toLinear($b);
    }

    /**
     * Calcule le ratio de contraste WCAG 2.1 entre deux couleurs (1.0 à 21.0).
     */
    public function contrastRatio(string $hex1, string $hex2): float
    {
        $l1 = $this->relativeLuminance($hex1);
        $l2 = $this->relativeLuminance($hex2);

        $lighter = max($l1, $l2);
        $darker = min($l1, $l2);

        return round(($lighter + 0.05) / ($darker + 0.05), 2);
    }

    /**
     * Retourne la couleur de texte la plus lisible parmi les candidats donnés,
     * avec repli garanti sur #FFFFFF ou #000000 si aucun candidat n'atteint WCAG AA (4.5:1).
     *
     * @param  array<int, string>  $preferredCandidates
     */
    public function bestTextColor(string $backgroundHex, array $preferredCandidates = ['#FFFFFF', '#000000']): string
    {
        $bg = $this->normalizeHex($backgroundHex);

        foreach ($preferredCandidates as $candidate) {
            $normalized = $this->normalizeHex($candidate);
            if ($this->contrastRatio($bg, $normalized) >= self::WCAG_AA_NORMAL_TEXT) {
                return $normalized;
            }
        }

        $whiteRatio = $this->contrastRatio($bg, '#FFFFFF');
        $blackRatio = $this->contrastRatio($bg, '#000000');

        return $whiteRatio >= $blackRatio ? '#FFFFFF' : '#000000';
    }

    /**
     * Génère toutes les variables CSS de marque + les couleurs de texte accessibles calculées.
     *
     * @return array<string, string>
     */
    public function resolveThemeVariables(Company $company): array
    {
        $primary = $this->normalizeHex($company->primary_color ?: '#3B1B8F');
        $accent = $this->normalizeHex($company->accent_color ?: '#FFF000');
        $dark = $this->normalizeHex($company->dark_color ?: '#000000');
        $light = $this->normalizeHex($company->light_color ?: '#FFFFFF');

        $onPrimary = $this->bestTextColor($primary, [$light, '#FFFFFF', '#000000']);
        $accentOnPrimary = $this->contrastRatio($primary, $accent) >= self::WCAG_AA_LARGE_TEXT
            ? $accent
            : $onPrimary;

        // Sur bouton accent (ex: jaune #FFF000), privilégier la couleur primaire (ex: violet #3B1B8F) si lisible, sinon noir/blanc
        $onAccent = $this->bestTextColor($accent, [$primary, $dark, '#000000', '#FFFFFF']);

        // Sur fond clair : JAMAIS la couleur accent claire (ex: jaune sur blanc interdit) -> primaire ou sombre
        $onLight = $this->bestTextColor($light, [$dark, $primary, '#000000']);
        $primaryOnLight = $this->contrastRatio($light, $primary) >= self::WCAG_AA_NORMAL_TEXT
            ? $primary
            : $onLight;

        // Sur fond sombre (mode sombre)
        $onDark = $this->bestTextColor($dark, [$light, '#FFFFFF']);
        $accentOnDark = $this->contrastRatio($dark, $accent) >= self::WCAG_AA_NORMAL_TEXT
            ? $accent
            : $onDark;

        return [
            '--brand-primary' => $primary,
            '--brand-accent' => $accent,
            '--brand-dark' => $dark,
            '--brand-light' => $light,
            '--brand-on-primary' => $onPrimary,
            '--brand-accent-on-primary' => $accentOnPrimary,
            '--brand-on-accent' => $onAccent,
            '--brand-on-light' => $onLight,
            '--brand-primary-on-light' => $primaryOnLight,
            '--brand-on-dark' => $onDark,
            '--brand-accent-on-dark' => $accentOnDark,
        ];
    }

    /**
     * Audite la palette d'une entreprise pour l'aperçu administrateur.
     *
     * @return array<int, array<string, mixed>>
     */
    public function auditCompanyPalette(Company $company): array
    {
        $vars = $this->resolveThemeVariables($company);

        $checks = [
            [
                'label' => 'Texte sur couleur principale (en-tête)',
                'bg' => $vars['--brand-primary'],
                'fg' => $vars['--brand-on-primary'],
                'min' => self::WCAG_AA_NORMAL_TEXT,
            ],
            [
                'label' => 'Poste / accent sur couleur principale',
                'bg' => $vars['--brand-primary'],
                'fg' => $vars['--brand-accent-on-primary'],
                'min' => self::WCAG_AA_LARGE_TEXT,
            ],
            [
                'label' => 'Texte sur bouton d\'action principal',
                'bg' => $vars['--brand-accent'],
                'fg' => $vars['--brand-on-accent'],
                'min' => self::WCAG_AA_NORMAL_TEXT,
            ],
            [
                'label' => 'Texte principal sur fond clair',
                'bg' => $vars['--brand-light'],
                'fg' => $vars['--brand-on-light'],
                'min' => self::WCAG_AA_NORMAL_TEXT,
            ],
            [
                'label' => 'Titres / icônes sur fond clair',
                'bg' => $vars['--brand-light'],
                'fg' => $vars['--brand-primary-on-light'],
                'min' => self::WCAG_AA_NORMAL_TEXT,
            ],
        ];

        return array_map(function (array $check): array {
            $ratio = $this->contrastRatio($check['bg'], $check['fg']);

            return [
                'label' => $check['label'],
                'bg' => $check['bg'],
                'fg' => $check['fg'],
                'ratio' => $ratio,
                'passes' => $ratio >= $check['min'],
            ];
        }, $checks);
    }
}
