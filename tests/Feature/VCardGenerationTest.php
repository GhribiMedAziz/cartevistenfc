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

class VCardGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_vcard_endpoint_returns_valid_vcard_3_0_and_records_save_action(): void
    {
        $company = Company::query()->create([
            'name' => 'MHIRSI ABRASIVES',
            'slug' => 'mhirsi-abrasives',
            'website' => 'https://www.mhirsiabrasives.com/',
            'address' => 'Z.I Charguia 2, Ariana',
        ]);

        $profile = Profile::query()->create([
            'company_id' => $company->id,
            'slug' => 'karim-ben-ali-test',
            'first_name' => 'Karim',
            'last_name' => 'Ben Ali',
            'job_title' => 'Directeur commercial',
            'department' => 'Ventes',
            'mobile' => '+216 98 100 101',
            'email' => 'k.benali@mhirsiabrasives.com',
            'is_active' => true,
        ]);

        Card::query()->create([
            'profile_id' => $profile->id,
            'status' => CardStatus::ACTIVE,
        ]);

        $response = $this->get('/c/karim-ben-ali-test/vcard?s=nfc');

        $response->assertOk();
        $this->assertStringContainsString('text/vcard', (string) $response->headers->get('Content-Type'));

        $content = $response->getContent();
        $this->assertStringContainsString('BEGIN:VCARD', $content);
        $this->assertStringContainsString('VERSION:3.0', $content);
        $this->assertStringContainsString('FN:Karim Ben Ali', $content);
        $this->assertStringContainsString('ORG:MHIRSI ABRASIVES;Ventes', $content);
        $this->assertStringContainsString('TITLE:Directeur commercial', $content);
        $this->assertStringContainsString('END:VCARD', $content);

        $this->assertDatabaseHas('scans', [
            'profile_id' => $profile->id,
            'source' => ScanSource::NFC->value,
            'action' => ScanAction::SAVE_CONTACT->value,
        ]);
    }
}
