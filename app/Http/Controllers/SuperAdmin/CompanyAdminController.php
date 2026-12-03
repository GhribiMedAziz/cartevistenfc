<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreCompanyAdminRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CompanyAdminController extends Controller
{
    public function index(Company $company): View
    {
        $admins = $company->users()
            ->where('role', UserRole::COMPANY_ADMIN->value)
            ->latest()
            ->get();

        return view('super-admin.companies.admins', compact('company', 'admins'));
    }

    public function store(StoreCompanyAdminRequest $request, Company $company): RedirectResponse
    {
        $data = $request->validated();

        User::query()->create([
            'company_id' => $company->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => UserRole::COMPANY_ADMIN,
            'is_active' => true,
        ]);

        return back()->with('status', "Administrateur « {$data['name']} » créé pour {$company->name}.");
    }

    public function toggleActive(Company $company, User $user): RedirectResponse
    {
        if ($user->company_id !== $company->id || $user->role !== UserRole::COMPANY_ADMIN) {
            abort(404);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $state = $user->is_active ? 'activé' : 'désactivé';

        return back()->with('status', "Compte administrateur {$state}.");
    }
}
