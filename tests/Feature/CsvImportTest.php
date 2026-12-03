<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CsvImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_admin_can_import_valid_employees_and_get_error_report_for_invalid_rows(): void
    {
        $company = Company::query()->create(['name' => 'Mhirsi', 'slug' => 'mhirsi']);
        $admin = User::query()->create([
            'company_id' => $company->id,
            'name' => 'Admin Mhirsi',
            'email' => 'admin@mhirsi.tn',
            'password' => bcrypt('Password123!'),
            'role' => UserRole::COMPANY_ADMIN,
            'is_active' => true,
        ]);

        $csvContent = "first_name;last_name;job_title;email\n"
            ."Sami;Khelifi;Commercial;s.khelifi@mhirsi.tn\n"
            ."Nadia;Mansouri;Export;n.mansouri@mhirsi.tn\n"
            .";SansPrenom;;bad-email\n";

        $file = UploadedFile::fake()->createWithContent('employees.csv', $csvContent);

        $response = $this->actingAs($admin)->post('/admin/employees/import', [
            'csv_file' => $file,
            'create_accounts' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('import_report', function (array $report): bool {
            return $report['created'] === 2
                && $report['skipped'] === 1
                && count($report['errors']) === 1;
        });

        $this->assertDatabaseCount('profiles', 2);
        $this->assertDatabaseCount('cards', 2);
    }
}
