<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class PublicCatalogCache
{
    private const VERSION_KEY = 'public_catalog_version';

    /**
     * Active locale plus English fallback so public pages avoid serializing unused translations.
     *
     * @return list<string>
     */
    public static function locales(string $locale): array
    {
        return array_values(array_unique([$locale, 'en']));
    }

    /**
     * Remember a public catalog payload under the current cache version.
     */
    public static function remember(string $key, callable $callback, int $ttlSeconds = 600): mixed
    {
        $version = (int) Cache::get(self::VERSION_KEY, 1);

        return Cache::remember("catalog:v{$version}:{$key}", $ttlSeconds, $callback);
    }

    /**
     * Bump the catalog cache version so all cached public listings refresh immediately.
     */
    public static function flush(): void
    {
        try {
            $next = (int) Cache::get(self::VERSION_KEY, 1) + 1;
            Cache::forever(self::VERSION_KEY, $next);
        } catch (\Throwable) {
            // Never break writes if cache store is temporarily unavailable during migrations/boot.
        }
    }
}

