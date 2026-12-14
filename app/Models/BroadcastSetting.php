<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BroadcastSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    protected static ?array $memo = null;

    public static function flushMemo(): void
    {
        static::$memo = null;
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        if (static::$memo === null) {
            try {
                static::$memo = static::query()->pluck('value', 'key')->toArray();
            } catch (\Throwable) {
                static::$memo = [];
            }
        }

        return static::$memo[$key] ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        $stored = is_bool($value) ? ($value ? '1' : '0') : (string) $value;

        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $stored, 'group' => $group]
        );

        static::$memo = null;
    }
}
