<?php

namespace App\Services;

use App\Enums\CardStatus;
use App\Enums\UserRole;
use App\Models\Card;
use App\Models\Company;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EmployeeCsvImportService
{
    /**
     * Importe des employés depuis un fichier CSV et retourne un rapport détaillé.
     *
     * @return array{created: int, skipped: int, errors: array<int, string>}
     */
    public function import(Company $company, UploadedFile $file, bool $createUserAccounts = false): array
    {
        $content = file_get_contents($file->getRealPath());
        if ($content === false || trim($content) === '') {
            return ['created' => 0, 'skipped' => 0, 'errors' => ['Le fichier CSV est vide.']];
        }

        // Supprimer le BOM UTF-8 éventuel
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;

        $lines = preg_split('/\r\n|\n|\r/', trim($content));
        if (! $lines || count($lines) < 2) {
            return ['created' => 0, 'skipped' => 0, 'errors' => ['Le CSV doit contenir une ligne d\'en-tête et au moins un employé.']];
        }

        $delimiter = str_contains($lines[0], ';') ? ';' : ',';
        $headers = array_map(
            static fn ($h) => strtolower(trim((string) $h)),
            str_getcsv($lines[0], $delimiter)
        );

        $created = 0;
        $skipped = 0;
        $errors = [];

        foreach (array_slice($lines, 1) as $index => $line) {
            $lineNumber = $index + 2;
            if (trim($line) === '') {
                continue;
            }

            $values = str_getcsv($line, $delimiter);
            if (count($values) !== count($headers)) {
                $skipped++;
                $errors[] = "Ligne {$lineNumber} : nombre de colonnes invalide (".count($values).' au lieu de '.count($headers).').';
                continue;
            }

            $row = array_combine($headers, array_map('trim', $values));

            $validator = Validator::make($row, [
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'job_title' => ['required', 'string', 'max:150'],
                'department' => ['nullable', 'string', 'max:120'],
                'phone' => ['nullable', 'string', 'max:40'],
                'mobile' => ['nullable', 'string', 'max:40'],
                'whatsapp' => ['nullable', 'string', 'max:40'],
                'email' => ['nullable', 'email', 'max:150'],
                'bio' => ['nullable', 'string', 'max:1000'],
                'language' => ['nullable', 'in:fr,ar,en'],
                'uid_nfc' => ['nullable', 'string', 'max:64', 'unique:cards,uid_nfc'],
            ]);

            if ($validator->fails()) {
                $skipped++;
                $errors[] = "Ligne {$lineNumber} ({$row['first_name']} {$row['last_name']}) : ".implode(' ', $validator->errors()->all());
                continue;
            }

            $data = $validator->validated();

            DB::transaction(function () use ($company, $data, $createUserAccounts): void {
                $userId = null;

                if ($createUserAccounts && ! empty($data['email']) && ! User::query()->where('email', $data['email'])->exists()) {
                    $user = User::query()->create([
                        'company_id' => $company->id,
                        'name' => trim("{$data['first_name']} {$data['last_name']}"),
                        'email' => $data['email'],
                        'password' => Hash::make(Str::random(24)),
                        'role' => UserRole::EMPLOYEE,
                        'is_active' => true,
                    ]);
                    $userId = $user->id;
                }

                $profile = Profile::query()->create([
                    'user_id' => $userId,
                    'company_id' => $company->id,
                    'slug' => Profile::generateUniqueSlug($data['first_name'], $data['last_name']),
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'job_title' => $data['job_title'],
                    'department' => $data['department'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'mobile' => $data['mobile'] ?? null,
                    'whatsapp' => $data['whatsapp'] ?? null,
                    'email' => $data['email'] ?? null,
                    'bio' => $data['bio'] ?? null,
                    'website' => $company->website,
                    'language' => $data['language'] ?? 'fr',
                    'is_active' => true,
                ]);

                Card::query()->create([
                    'profile_id' => $profile->id,
                    'uid_nfc' => ! empty($data['uid_nfc']) ? $data['uid_nfc'] : null,
                    'status' => CardStatus::ACTIVE,
                ]);
            });

            $created++;
        }

        return [
            'created' => $created,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    public function generateTemplateCsv(): string
    {
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'first_name',
            'last_name',
            'job_title',
            'department',
            'phone',
            'mobile',
            'whatsapp',
            'email',
            'bio',
            'language',
            'uid_nfc',
        ], ';');

        fputcsv($handle, [
            'Sami',
            'Khelifi',
            'Ingénieur Commercial',
            'Ventes',
            '+216 71 941 102',
            '+216 98 200 300',
            '21698200300',
            's.khelifi@mhirsiabrasives.com',
            'Spécialiste solutions abrasives industrielles.',
            'fr',
            '',
        ], ';');

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv !== false ? $csv : '';
    }
}
