<?php

namespace App\Modules\Security\Models;

use Illuminate\Database\Eloquent\Model;

class LoginEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'email', 'event', 'ip_address', 'user_agent'];

    public static function record(string $event, ?int $userId, ?string $email): void
    {
        static::create([
            'user_id' => $userId,
            'email' => $email,
            'event' => $event,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 500),
        ]);
    }
}
