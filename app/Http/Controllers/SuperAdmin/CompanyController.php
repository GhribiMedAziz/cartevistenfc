<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreCompanyRequest;
use App\Http\Requests\SuperAdmin\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::query()
            ->withCount(['profiles', 'users'])
            ->latest()
            ->paginate(15);

        return view('super-admin.companies.index', compact('companies'));
    }

    public function create(): View
    {
        return view('super-admin.companies.create');
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        $company = Company::query()->create($data);

        return redirect()
            ->route('super-admin.companies.admins.index', $company)
            ->with('status', "Entreprise « {$company->name} » créée. Vous pouvez maintenant ajouter son administrateur.");
    }

    public function edit(Company $company): View
    {
        return view('super-admin.companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', false);

        $company->update($data);

        return redirect()
            ->route('super-admin.companies.index')
            ->with('status', "Entreprise « {$company->name} » mise à jour.");
    }

    public function toggleActive(Company $company): RedirectResponse
    {
        $company->update(['is_active' => ! $company->is_active]);

        $state = $company->is_active ? 'activée' : 'désactivée';

        return back()->with('status', "Entreprise « {$company->name} » {$state}.");
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'entreprise';
        $slug = $base;
        $counter = 1;

        while (Company::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
