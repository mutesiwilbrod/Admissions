<?php

namespace App\Services;

use App\Models\Application;

class EligibilityService
{
    public function check(Application $application): array
    {
        $programme = $application->programme;
        $education = $application->education_background ?? [];

        $eligible = true;
        $reason = null;

        if ($programme->academic_qualification) {
            $hasQualification = collect($education)->contains(function ($edu) use ($programme) {
                return isset($edu['qualification']) &&
                    strtolower($edu['qualification']) === strtolower($programme->academic_qualification);
            });
            if (!$hasQualification) {
                $eligible = false;
                $reason = "Required qualification: {$programme->academic_qualification}";
            }
        }

        return ['eligible' => $eligible, 'reason' => $reason];
    }
}
