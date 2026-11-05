<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushNotificationSetting extends Model
{
    protected $fillable = [
        'enabled',
        'vapid_public_key',
        'vapid_private_key',
        'vapid_subject',
        'topics',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'vapid_private_key' => 'encrypted',
            'topics' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            ['enabled' => false, 'topics' => []],
        );
    }
}
