<?php

namespace App\Policies;

use App\Models\User;

abstract class SiteErpPolicy
{
    abstract protected function permission(): string;

    public function viewAny(User $user): bool
    {
        return $this->allows($user);
    }

    public function view(User $user, mixed $model): bool
    {
        return $this->allows($user);
    }

    public function create(User $user): bool
    {
        return $this->allows($user);
    }

    public function update(User $user, mixed $model): bool
    {
        return $this->allows($user);
    }

    public function delete(User $user, mixed $model): bool
    {
        return $this->allows($user);
    }

    protected function allows(User $user): bool
    {
        return $user->hasRole('Admin') || $user->can($this->permission());
    }
}
