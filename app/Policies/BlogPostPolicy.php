<?php

namespace App\Policies;

use App\Models\User;

class BlogPostPolicy
{
    public function manage(User $user): bool
    {
        return $user->is_active && ($user->is_admin || $user->hasAnyRole([User::ROLE_ADMIN, User::ROLE_MANAGER]));
    }
}
