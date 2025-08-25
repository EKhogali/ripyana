<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    private function hasAnyRole(User $user, array $roles): bool
    {
        return $user->roles()
            ->whereIn('slug', $roles)
            ->orWhereIn('name', $roles)
            ->exists();
    }

    public function viewAny(User $user): bool
    {
        return $this->hasAnyRole($user, ['admin', 'manager']);
    }

    public function view(User $user, User $model): bool
    {
        return $this->hasAnyRole($user, ['admin', 'manager']);
    }

    public function create(User $user): bool
    {
        return $this->hasAnyRole($user, ['admin']);
    }

    public function update(User $user, User $model): bool
    {
        return $this->hasAnyRole($user, ['admin']);
    }

    public function delete(User $user, User $model): bool
    {
        return $this->hasAnyRole($user, ['admin']);
    }

    public function restore(User $user, User $model): bool
    {
        return $this->hasAnyRole($user, ['admin']);
    }

    public function forceDelete(User $user, User $model): bool
    {
        return $this->hasAnyRole($user, ['admin']);
    }
}
