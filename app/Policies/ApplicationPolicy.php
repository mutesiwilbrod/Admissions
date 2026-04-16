<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\Applicant;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApplicationPolicy
{
    use HandlesAuthorization;

    public function viewAny($user): bool
    {
        return true;
    }

    public function view($user, Application $application): bool
    {
        if ($user instanceof User) {
            return true;
        }
        if ($user instanceof Applicant) {
            return $application->applicant_id === $user->id;
        }
        return false;
    }

    public function create($user): bool
    {
        return $user instanceof Applicant;
    }

    public function approve($user): bool
    {
        return $user instanceof User && $user->isAdmissionOfficer();
    }

    public function reject($user): bool
    {
        return $user instanceof User && $user->isAdmissionOfficer();
    }
}
