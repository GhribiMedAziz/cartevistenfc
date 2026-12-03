<?php

namespace Tests\Feature;

use App\Enums\CardStatus;
use App\Models\Card;
use App\Models\Company;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_profile_renders_with_brand_colors_noindex_and_rtl_support(): void
    {
        $company = Company::query()->create([
            'name' => 'MHIRSI ABRASIVES',
            'slug' => 'mhirsi-abrasives',
            'primary_color' => '#3B1B8F',
            'accent_color' => '#FFF000',
            'dark_color' => '#000000',
            'light_color' => '#FFFFFF',
            'is_active' => true,
        ]);

        $profile = Profile::query()->create([
            'company_id' => $company->id,
            'slug' => 'salma-trabelsi-test',
            'first_name' => 'Salma',
            'last_name' => 'Trabelsi',
            'job_title' => 'Responsable export',
            'is_active' => true,
        ]);

        Card::query()->create([
            'profile_id' => $profile->id,
            'status' => CardStatus::ACTIVE,
        ]);

        $response = $this->get('/c/salma-trabelsi-test?s=qr');
        $response->assertOk();
        $response->assertSee('Salma Trabelsi');
        $response->assertSee('#3B1B8F');
        $response->assertSee('#FFF000');
        $response->assertSee('noindex, nofollow');

        $rtlResponse = $this->get('/c/salma-trabelsi-test?lang=ar');
        $rtlResponse->assertOk();
        $rtlResponse->assertSee('dir="rtl"', false);
    }

    public function test_lost_card_or_inactive_company_shows_unavailable_page(): void
    {
        $company = Company::query()->create([
            'name' => 'MHIRSI ABRASIVES',
            'slug' => 'mhirsi-abrasives',
            'is_active' => true,
        ]);

        $profile = Profile::query()->create([
            'company_id' => $company->id,
            'slug' => 'carte-perdue-test',
            'first_name' => 'Youssef',
            'last_name' => 'Gharbi',
            'job_title' => 'Technico-commercial',
            'is_active' => true,
        ]);

        Card::query()->create([
            'profile_id' => $profile->id,
            'status' => CardStatus::LOST,
        ]);

        $response = $this->get('/c/carte-perdue-test');
        $response->assertStatus(404);
        $response->assertSee('Carte indisponible');
    }
}
