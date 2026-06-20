<?php

namespace App\Policies;

use App\Models\CaseExtraction;
use App\Models\CourtCase;
use App\Models\User;

class CourtCasePolicy
{
    public function update(User $user, CaseExtraction|CourtCase $model): bool
    {
        return $user->hasAnyRole(['clerk', 'admin']);
    }

    public function view(User $user, CourtCase $case): bool
    {
        return $user->hasAnyRole(['clerk', 'judge', 'admin']);
    }
}
