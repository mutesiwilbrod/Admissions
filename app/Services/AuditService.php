<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditService
{
    public function log(
        string $action,
        $model = null,
        $userId = null,
        $userType = null,
        array $oldValues = [],
        array $newValues = [],
        ?Request $request = null
    ): void {
        AuditLog::create([
            'action'     => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id'   => $model?->id,
            'user_id'    => $userId,
            'user_type'  => $userType,
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
