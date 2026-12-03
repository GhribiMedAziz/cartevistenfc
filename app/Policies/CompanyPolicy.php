<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::SUPER_ADMIN;
    }

    public function view(User $user, Company $company): bool
    {
        if ($user->role === UserRole::SUPER_ADMIN) {
            return true;
        }

        return $user->role === UserRole::COMPANY_ADMIN
            && $user->company_id === $company->id;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::SUPER_ADMIN;
    }

    public function update(User $user, Company $company): bool
    {
        return $this->view($user, $company);
    }

    public function toggleActive(User $user, Company $company): bool
    {
        return $user->role === UserRole::SUPER_ADMIN;
    }
}
