<?php

namespace Database\Seeders;

use App\Enums\CardStatus;
use App\Enums\ScanAction;
use App\Enums\ScanSource;
use App\Enums\UserRole;
use App\Models\Card;
use App\Models\Company;
use App\Models\Profile;
use App\Models\Scan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MhirsiDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin de la plateforme
        User::query()->updateOrCreate(
            ['email' => 'admin@cartevistenfc.tn'],
            [
                'company_id' => null,
                'name' => 'Super Admin',
                'password' => Hash::make('Password123!'),
                'role' => UserRole::SUPER_ADMIN,
                'is_active' => true,
            ]
        );

        // 2. Client pilote : MHIRSI ABRASIVES
        $company = Company::query()->updateOrCreate(
            ['slug' => 'mhirsi-abrasives'],
            [
                'name' => 'MHIRSI ABRASIVES',
                'logo_path' => 'logos/mhirsi-logo.png',
                'primary_color' => '#3B1B8F',
                'accent_color' => '#FFF000',
                'dark_color' => '#000000',
                'light_color' => '#FFFFFF',
                'website' => 'https://www.mhirsiabrasives.com/',
                'address' => 'Z.I Charguia 2, Impasse des Entrepreneurs, Ariana, Tunisie',
                'phone' => '+216 71 941 102',
                'email' => 'commercial@ema.com.tn',
                'social_links' => [
                    'linkedin' => 'https://www.linkedin.com/company/mhirsi-abrasives/',
                    'facebook' => 'https://www.facebook.com/mhirsiabrasives/',
                ],
                'is_active' => true,
            ]
        );

        // 3. Administrateur de l'entreprise pilote
        User::query()->updateOrCreate(
            ['email' => 'admin@mhirsiabrasives.com'],
            [
                'company_id' => $company->id,
                'name' => 'Admin Mhirsi Abrasives',
                'password' => Hash::make('Password123!'),
                'role' => UserRole::COMPANY_ADMIN,
                'is_active' => true,
            ]
        );

        // 4. 5 employés fictifs avec postes variés
        $employees = [
            [
                'slug' => 'karim-ben-ali-1001',
                'first_name' => 'Karim',
                'last_name' => 'Ben Ali',
                'job_title' => 'Directeur commercial',
                'department' => 'Direction Commerciale',
                'phone' => '+216 71 941 102',
                'mobile' => '+216 98 100 101',
                'whatsapp' => '21698100101',
                'email' => 'k.benali@mhirsiabrasives.com',
                'bio' => 'Accompagnement des industriels en Tunisie et au Maghreb depuis plus de 15 ans dans le choix des solutions abrasives.',
                'linkedin' => 'https://www.linkedin.com/in/karim-ben-ali-demo',
            ],
            [
                'slug' => 'salma-trabelsi-1002',
                'first_name' => 'Salma',
                'last_name' => 'Trabelsi',
                'job_title' => 'Responsable export',
                'department' => 'Export & Afrique',
                'phone' => '+216 71 941 102',
                'mobile' => '+216 98 100 102',
                'whatsapp' => '21698100102',
                'email' => 's.trabelsi@mhirsiabrasives.com',
                'bio' => 'Développement commercial sur les marchés Côte d\'Ivoire, Maroc, Libye et Algérie.',
                'linkedin' => 'https://www.linkedin.com/in/salma-trabelsi-demo',
            ],
            [
                'slug' => 'youssef-gharbi-1003',
                'first_name' => 'Youssef',
                'last_name' => 'Gharbi',
                'job_title' => 'Technico-commercial',
                'department' => 'Support Technique & Ventes',
                'phone' => '+216 71 941 102',
                'mobile' => '+216 98 100 103',
                'whatsapp' => '21698100103',
                'email' => 'y.gharbi@mhirsiabrasives.com',
                'bio' => 'Conseil technique sur les abrasifs agglomérés, superabrasifs et outillage industriel.',
                'linkedin' => null,
            ],
            [
                'slug' => 'amel-bouazizi-1004',
                'first_name' => 'Amel',
                'last_name' => 'Bouazizi',
                'job_title' => 'Responsable logistique',
                'department' => 'Supply Chain & Expéditions',
                'phone' => '+216 71 941 102',
                'mobile' => '+216 98 100 104',
                'whatsapp' => '21698100104',
                'email' => 'a.bouazizi@mhirsiabrasives.com',
                'bio' => 'Coordination des approvisionnements, stocks et livraisons nationales et internationales.',
                'linkedin' => null,
            ],
            [
                'slug' => 'ines-mansouri-1005',
                'first_name' => 'Inès',
                'last_name' => 'Mansouri',
                'job_title' => 'Assistante commerciale',
                'department' => 'Service Client',
                'phone' => '+216 71 941 102',
                'mobile' => '+216 98 100 105',
                'whatsapp' => '21698100105',
                'email' => 'i.mansouri@mhirsiabrasives.com',
                'bio' => 'Traitement des devis, suivi des commandes et relation client au quotidien.',
                'linkedin' => null,
            ],
        ];

        $sources = [ScanSource::NFC, ScanSource::QR, ScanSource::LINK];
        $actions = [
            ScanAction::VIEW,
            ScanAction::VIEW,
            ScanAction::VIEW,
            ScanAction::SAVE_CONTACT,
            ScanAction::CALL,
            ScanAction::WHATSAPP,
            ScanAction::EMAIL,
        ];
        $devices = ['mobile', 'mobile', 'mobile', 'tablet', 'desktop'];

        foreach ($employees as $index => $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'company_id' => $company->id,
                    'name' => "{$data['first_name']} {$data['last_name']}",
                    'password' => Hash::make('Password123!'),
                    'role' => UserRole::EMPLOYEE,
                    'is_active' => true,
                ]
            );

            $profile = Profile::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'job_title' => $data['job_title'],
                    'department' => $data['department'],
                    'phone' => $data['phone'],
                    'mobile' => $data['mobile'],
                    'whatsapp' => $data['whatsapp'],
                    'email' => $data['email'],
                    'bio' => $data['bio'],
                    'linkedin' => $data['linkedin'],
                    'website' => $company->website,
                    'language' => 'fr',
                    'is_active' => true,
                ]
            );

            Card::query()->firstOrCreate(
                ['profile_id' => $profile->id],
                [
                    'uid_nfc' => sprintf('04A1B2C3D4E50%d', $index + 1),
                    'status' => CardStatus::ACTIVE,
                ]
            );

            // Générer des scans réalistes sur les 30 derniers jours si aucun scan n'existe encore
            if ($profile->scans()->count() === 0) {
                $scanCount = 25 - ($index * 3);
                for ($i = 0; $i < $scanCount; $i++) {
                    Scan::query()->create([
                        'profile_id' => $profile->id,
                        'source' => $sources[array_rand($sources)],
                        'action' => $actions[array_rand($actions)],
                        'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X)',
                        'device_type' => $devices[array_rand($devices)],
                        'country' => 'TN',
                        'created_at' => now()->subDays(rand(0, 29))->subHours(rand(0, 23)),
                    ]);
                }
            }
        }
    }
}
