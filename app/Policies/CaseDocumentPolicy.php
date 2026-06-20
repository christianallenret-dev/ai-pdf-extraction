<?php

namespace App\Policies;

use App\Models\CaseDocument;
use App\Models\User;

class CaseDocumentPolicy
{
    /**
     * NOTE: hasAnyRole() below assumes your existing app already has some
     * role mechanism (e.g. spatie/laravel-permission). Swap these checks
     * for whatever role/permission system your enterprise app already uses.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['clerk', 'admin']);
    }

    public function view(User $user, CaseDocument $document): bool
    {
        return $user->hasAnyRole(['clerk', 'judge', 'admin']);
    }
}
