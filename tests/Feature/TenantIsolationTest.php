<?php

namespace Tests\Feature;

use App\Enums\CardStatus;
use App\Enums\UserRole;
use App\Models\Card;
use App\Models\Company;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_admin_cannot_access_another_companys_profile_or_qr_code(): void
    {
        $companyA = Company::query()->create(['name' => 'Entreprise A', 'slug' => 'entreprise-a']);
        $companyB = Company::query()->create(['name' => 'Entreprise B', 'slug' => 'entreprise-b']);

        $adminB = User::query()->create([
            'company_id' => $companyB->id,
            'name' => 'Admin B',
            'email' => 'admin@b.tn',
            'password' => bcrypt('Password123!'),
            'role' => UserRole::COMPANY_ADMIN,
            'is_active' => true,
        ]);

        $profileA = Profile::query()->create([
            'company_id' => $companyA->id,
            'slug' => 'employe-a-1234',
            'first_name' => 'Ali',
            'last_name' => 'Ben Salah',
            'job_title' => 'Directeur',
            'is_active' => true,
        ]);

        Card::query()->create(['profile_id' => $profileA->id, 'status' => CardStatus::ACTIVE]);

        $this->actingAs($adminB)
            ->get("/admin/employees/{$profileA->id}/edit")
            ->assertForbidden();

        $this->actingAs($adminB)
            ->get("/admin/qr-codes/{$profileA->id}/svg")
            ->assertForbidden();

        $this->actingAs($adminB)
            ->patch("/admin/employees/{$profileA->id}/card-status", ['status' => 'lost'])
            ->assertForbidden();

        $this->actingAs($adminB)
            ->get('/super-admin/companies')
            ->assertForbidden();
    }
}
