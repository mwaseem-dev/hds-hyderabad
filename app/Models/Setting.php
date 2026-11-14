<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /**
     * Cache key for all site settings.
     */
    public const CACHE_KEY = 'site_settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(function () {
            Cache::forget(self::CACHE_KEY);
        });
    }

    /**
     * Retrieve all settings as a key-value array from cache.
     *
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return static::pluck('value', 'key')->all();
        });
    }

    /**
     * Clear the settings cache.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Set a setting value (insert or update).
     */
    public static function set(string $key, ?string $value): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Set multiple settings at once.
     *
     * @param  array<string, string|null>  $settings
     */
    public static function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            static::set($key, $value);
        }
    }

    /**
     * Normalize a phone number to international WhatsApp format (11-15 digits without +).
     * Converts leading +92, 0092, or 0 to 92.
     */
    public static function normalizeWhatsApp(?string $number): ?string
    {
        if ($number === null) {
            return null;
        }

        $cleaned = trim($number);

        if (str_starts_with($cleaned, '+92')) {
            $cleaned = '92'.substr($cleaned, 3);
        } elseif (str_starts_with($cleaned, '0092')) {
            $cleaned = '92'.substr($cleaned, 4);
        } elseif (str_starts_with($cleaned, '0')) {
            $cleaned = '92'.substr($cleaned, 1);
        }

        return preg_replace('/\D+/', '', $cleaned);
    }

    /**
     * Normalize a phone number to international E.164 format with + (+92XXXXXXXXXX).
     * Returns null if the number is empty or not plausible for Pakistan.
     */
    public static function normalizeInternationalPhone(?string $number): ?string
    {
        if ($number === null) {
            return null;
        }

        $cleaned = preg_replace('/[\s\-\(\)\.]/', '', trim($number));
        if (empty($cleaned)) {
            return null;
        }

        $standardized = null;
        if (str_starts_with($cleaned, '+92')) {
            $standardized = substr($cleaned, 3);
        } elseif (str_starts_with($cleaned, '0092')) {
            $standardized = substr($cleaned, 4);
        } elseif (str_starts_with($cleaned, '92')) {
            $standardized = substr($cleaned, 2);
        } elseif (str_starts_with($cleaned, '0')) {
            $standardized = substr($cleaned, 1);
        }

        if ($standardized !== null && ctype_digit($standardized) && strlen($standardized) >= 9 && strlen($standardized) <= 10) {
            return '+92'.$standardized;
        }

        return null;
    }
}
