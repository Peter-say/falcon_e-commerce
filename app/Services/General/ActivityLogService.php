<?php

namespace App\Services\General;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    public static function write($level, $action, $payload = [])
    {
        ActivityLog::create([
            'user_id'    => auth()->id(),
            'level'      => $level,
            'action'     => $action,
            'payload'    => $payload,
            'ip_address' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
        ]);
    }
}
