<?php

namespace App\Services;

use App\Models\ActivityLog;

class AuditService
{
    public static function log(
        $action,
        $module = null,
        $description = null,
        $properties = []
    ) {

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'properties' => $properties
        ]);
    }
}