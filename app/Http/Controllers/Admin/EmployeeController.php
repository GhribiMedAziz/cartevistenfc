<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CardStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use App\Http\Requests\Admin\UpdateEmployeeRequest;
use App\Models\Card;
use App\Models\Profile;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService,
    ) {}

    public function index(Request $request): View
    {
        $company = $request->user()->company;
        $search = trim((string) $request->query('q', ''));
        $cardStatus = (string) $request->query('status', '');

        $profiles = $company->profiles()
            ->with('latestCard')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('job_title', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($cardStatus, array_column(CardStatus::cases(), 'value'), true), function ($query) use ($cardStatus): void {
                $query->whereHas('cards', fn ($c) => $c->where('status', $cardStatus));
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees.index', compact('company', 'profiles', 'search', 'cardStatus'));
    }

    public function create(): View
    {
        return view('admin.employees.create');
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $company = $request->user()->company;
        $data = $request->validated();

        $photoPath = $request->hasFile('photo')
            ? $this->imageUploadService->upload($request->file('photo'), 'photos', 600)
            : null;

        DB::transaction(function () use ($company, $data, $photoPath, $request): void {
            $userId = null;

            if ($request->boolean('create_account') && ! empty($data['email']) && ! User::query()->where('email', $data['email'])->exists()) {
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
                'photo_path' => $photoPath,
                'bio' => $data['bio'] ?? null,
                'linkedin' => $data['linkedin'] ?? null,
                'facebook' => $data['facebook'] ?? null,
                'instagram' => $data['instagram'] ?? null,
                'website' => $data['website'] ?? $company->website,
                'language' => $data['language'],
                'is_active' => true,
            ]);

            Card::query()->create([
                'profile_id' => $profile->id,
                'uid_nfc' => ! empty($data['uid_nfc']) ? $data['uid_nfc'] : null,
                'status' => CardStatus::ACTIVE,
            ]);
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Employé « {$data['first_name']} {$data['last_name']} » créé avec succès.");
    }

    public function edit(Profile $profile): View
    {
        Gate::authorize('update', $profile);
        $profile->load('latestCard');

        return view('admin.employees.edit', compact('profile'));
    }

    public function update(UpdateEmployeeRequest $request, Profile $profile): RedirectResponse
    {
        Gate::authorize('update', $profile);
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->imageUploadService->upload(
                $request->file('photo'),
                'photos',
                600,
                $profile->photo_path
            );
        }

        $profile->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'job_title' => $data['job_title'],
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
            'mobile' => $data['mobile'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'email' => $data['email'] ?? null,
            'photo_path' => $data['photo_path'] ?? $profile->photo_path,
            'bio' => $data['bio'] ?? null,
            'linkedin' => $data['linkedin'] ?? null,
            'facebook' => $data['facebook'] ?? null,
            'instagram' => $data['instagram'] ?? null,
            'website' => $data['website'] ?? null,
            'language' => $data['language'],
            'is_active' => $request->boolean('is_active', false),
        ]);

        if ($profile->latestCard) {
            $profile->latestCard->update([
                'uid_nfc' => ! empty($data['uid_nfc']) ? $data['uid_nfc'] : null,
            ]);
        }

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Profil de {$profile->full_name} mis à jour.");
    }

    public function updateCardStatus(Request $request, Profile $profile): RedirectResponse
    {
        Gate::authorize('manageCard', $profile);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_column(CardStatus::cases(), 'value'))],
        ]);

        $status = CardStatus::from($validated['status']);

        $profile->cards()->update(['status' => $status->value]);

        if (! $profile->cards()->exists()) {
            Card::query()->create([
                'profile_id' => $profile->id,
                'status' => $status,
            ]);
        }

        return back()->with('status', "Statut de la carte de {$profile->full_name} : {$status->label()}.");
    }

    public function destroy(Profile $profile): RedirectResponse
    {
        Gate::authorize('delete', $profile);

        $name = $profile->full_name;
        $profile->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Profil de {$name} supprimé.");
    }
}
