<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class GlobalConfig extends Model
{
    protected $fillable = [
        'key',
        'value',
        'label',
        'group',
        'type',
        'is_public',
        'sort_order',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    /**
     * Get a config value by key, with optional default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("global_config:{$key}", 3600, function () use ($key, $default) {
            $row = static::query()->where('key', $key)->first();

            return $row?->value ?? $default;
        });
    }

    /**
     * Set a config value and bust its cache.
     */
    public static function set(string $key, mixed $value): void
    {
        static::query()->where('key', $key)->update(['value' => $value]);
        Cache::forget("global_config:{$key}");
    }

    /**
     * Return all configs keyed by group, ordered by sort_order.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function grouped(): array
    {
        return static::query()
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group')
            ->map(fn ($items) => $items->values()->toArray())
            ->toArray();
    }

    /**
     * Bust all cached config values.
     */
    public static function flushCache(): void
    {
        static::query()->pluck('key')->each(function (string $key) {
            Cache::forget("global_config:{$key}");
        });
    }
}
