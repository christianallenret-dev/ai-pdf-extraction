<?php

namespace App\Policies;

use App\Models\CourtCase;
use App\Models\User;

class CourtCasePolicy
{
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['clerk', 'admin']);
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['clerk', 'judge', 'admin']);
    }

    public function view(User $user, CourtCase $case): bool
    {
        return $user->hasAnyRole(['clerk', 'judge', 'admin']);
    }
}
