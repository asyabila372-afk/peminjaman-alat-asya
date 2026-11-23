<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log(string $aktivitas, ?int $userId = null): LogAktivitas
    {
        return LogAktivitas::create([
            'user_id' => $userId ?? Auth::id(),
            'aktivitas' => $aktivitas,
            'created_at' => now(),
        ]);
    }
}
