<?php

declare(strict_types=1);

namespace App\Config;

use PDO;

/**
 * Conexión sencilla a MySQL usando los datos del archivo .env.
 */
final class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host = Config::get('DB_HOST', '127.0.0.1');
            $db   = Config::get('DB_NAME', 'tienda_virtual');
            $user = Config::get('DB_USER', 'tienda_user');
            $pass = Config::get('DB_PASS', 'CambiarEstaClaveSegura123!');

            self::$instance = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }

        return self::$instance;
    }
}
