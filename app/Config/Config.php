<?php

declare(strict_types=1);

namespace App\Config;

/**
 * Carga y expone la configuración de la aplicación desde el archivo .env.
 */
final class Config
{
    private static bool $loaded = false;
    private static array $env = [];

    public static function load(string $envPath): void
    {
        if (self::$loaded) {
            return;
        }

        if (is_file($envPath) && is_readable($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines !== false) {
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#')) {
                        continue;
                    }
                    $parts = explode('=', $line, 2);
                    if (count($parts) !== 2) {
                        continue;
                    }
                    $key = trim($parts[0]);
                    $val = trim($parts[1]);
                    $val = trim($val, "\"'");
                    self::$env[$key] = $val;
                }
            }
        }

        self::$loaded = true;
    }

    public static function get(string $key, string $default = ''): string
    {
        if (isset(self::$env[$key])) {
            return self::$env[$key];
        }
        if (isset($_ENV[$key])) {
            return (string) $_ENV[$key];
        }
        $val = getenv($key);
        return $val !== false ? $val : $default;
    }

    public static function isDebug(): bool
    {
        return strtolower(self::get('APP_DEBUG', 'false')) === 'true';
    }
}
