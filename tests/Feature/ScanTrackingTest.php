<?php

namespace Tests\Feature;

use App\Enums\CardStatus;
use App\Enums\ScanAction;
use App\Enums\ScanSource;
use App\Models\Card;
use App\Models\Company;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScanTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_view_and_action_tracking_record_source_and_device_type(): void
    {
        $company = Company::query()->create(['name' => 'Mhirsi', 'slug' => 'mhirsi']);
        $profile = Profile::query()->create([
            'company_id' => $company->id,
            'slug' => 'amel-bouazizi-test',
            'first_name' => 'Amel',
            'last_name' => 'Bouazizi',
            'job_title' => 'Logistique',
            'is_active' => true,
        ]);
        Card::query()->create(['profile_id' => $profile->id, 'status' => CardStatus::ACTIVE]);

        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X)',
        ])->get('/c/amel-bouazizi-test?s=qr')->assertOk();

        $this->assertDatabaseHas('scans', [
            'profile_id' => $profile->id,
            'source' => ScanSource::QR->value,
            'action' => ScanAction::VIEW->value,
            'device_type' => 'mobile',
        ]);

        $this->postJson('/c/amel-bouazizi-test/track', [
            'action' => ScanAction::WHATSAPP->value,
            'source' => ScanSource::NFC->value,
        ])->assertNoContent();

        $this->assertDatabaseHas('scans', [
            'profile_id' => $profile->id,
            'source' => ScanSource::NFC->value,
            'action' => ScanAction::WHATSAPP->value,
        ]);
    }
}
