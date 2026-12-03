<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\User;

class ProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::COMPANY_ADMIN;
    }

    public function view(User $user, Profile $profile): bool
    {
        if ($user->role === UserRole::COMPANY_ADMIN) {
            return $user->company_id === $profile->company_id;
        }

        if ($user->role === UserRole::EMPLOYEE) {
            return $user->id === $profile->user_id && $user->company_id === $profile->company_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::COMPANY_ADMIN && $user->company_id !== null;
    }

    public function update(User $user, Profile $profile): bool
    {
        return $this->view($user, $profile);
    }

    public function delete(User $user, Profile $profile): bool
    {
        return $user->role === UserRole::COMPANY_ADMIN
            && $user->company_id === $profile->company_id;
    }

    public function manageCard(User $user, Profile $profile): bool
    {
        return $this->delete($user, $profile);
    }
}
