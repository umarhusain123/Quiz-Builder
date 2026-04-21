<?php
require_once __DIR__ . '/Env.php';
require_once __DIR__ . '/Logger.php';

final class Database
{
    private static ?PDO $pdo = null;

    private function __construct() {}
    private function __clone() {}

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        Env::load();

        $driver = Env::get('DB_DRIVER') ?: 'mysql';
        $host = Env::get('DB_HOST') ?: 'localhost';
        $port = Env::get('DB_PORT');
        $dbName = Env::get('DB_NAME') ?: '';
        $charset = Env::get('DB_CHARSET') ?: 'utf8mb4';

        $user = Env::get('DB_USER') ?: '';
        $pass = Env::get('DB_PASS') ?? '';

        $dsn = self::buildDsn($driver, $host, $port, $dbName, $charset);

        try {
            self::$pdo = new PDO(
                $dsn,
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (Throwable $e) {
            Logger::exception($e, [
                'component' => 'Database',
                'driver' => $driver,
                'host' => $host,
                'port' => $port,
                'dbName' => $dbName,
            ]);
            throw $e;
        }

        return self::$pdo;
    }

    private static function buildDsn(string $driver, string $host, ?string $port, string $dbName, string $charset): string
    {
        $driver = strtolower(trim($driver));

        if ($driver === 'sqlite') {
            $path = Env::get('DB_PATH') ?: ($dbName ?: ':memory:');
            return "sqlite:$path";
        }

        if ($driver === 'pgsql' || $driver === 'postgres' || $driver === 'postgresql') {
            $dsn = "pgsql:host={$host}";
            if (!empty($port)) {
                $dsn .= ";port={$port}";
            }
            if ($dbName !== '') {
                $dsn .= ";dbname={$dbName}";
            }
            return $dsn;
        }

        // default: mysql / mariadb via mysql PDO driver
        $dsn = "mysql:host={$host}";
        if (!empty($port)) {
            $dsn .= ";port={$port}";
        }
        if ($dbName !== '') {
            $dsn .= ";dbname={$dbName}";
        }
        if ($charset !== '') {
            $dsn .= ";charset={$charset}";
        }
        return $dsn;
    }
}

