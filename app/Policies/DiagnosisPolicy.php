<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Diagnosis;
use App\Models\User;

class DiagnosisPolicy
{
    /**
     * Determine whether the user can view the diagnosis.
     * Enforces object-level ownership check.
     */
    public function view(User $user, Diagnosis $diagnosis): bool
    {
        return $user->id === $diagnosis->user_id;
    }

    /**
     * Determine whether the user can delete the diagnosis.
     */
    public function delete(User $user, Diagnosis $diagnosis): bool
    {
        return $user->id === $diagnosis->user_id;
    }
}
