<?php

namespace App\Support;

/**
 * Tipos de servidor de banco configurados em config('webapps.database_drivers').
 */
class DatabaseDrivers
{
    /**
     * Tipos disponíveis: os que têm host definido no .env.
     *
     * @return array<string, array{label: string, host: string, port: int}>
     */
    public static function available(): array
    {
        return array_filter(config('webapps.database_drivers', []), fn ($d) => ! empty($d['host']));
    }

    public static function isAvailable(?string $driver): bool
    {
        return array_key_exists((string) $driver, self::available());
    }

    public static function label(string $driver): string
    {
        return config("webapps.database_drivers.{$driver}.label", $driver);
    }

    public static function host(string $driver): ?string
    {
        return config("webapps.database_drivers.{$driver}.host");
    }

    public static function port(string $driver): ?int
    {
        return config("webapps.database_drivers.{$driver}.port");
    }
}
