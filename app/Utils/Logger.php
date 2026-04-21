<?php
require_once __DIR__ . '/Env.php';

final class Logger
{
    private const LEVELS = [
        'debug' => 10,
        'info' => 20,
        'warn' => 30,
        'error' => 40,
    ];

    private function __construct() {}
    private function __clone() {}

    public static function debug(string $message, array $context = []): void
    {
        self::log('debug', $message, $context);
    }

    public static function info(string $message, array $context = []): void
    {
        self::log('info', $message, $context);
    }

    public static function warn(string $message, array $context = []): void
    {
        self::log('warn', $message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::log('error', $message, $context);
    }

    public static function exception(Throwable $e, array $context = []): void
    {
        $context = array_merge($context, [
            'exception' => get_class($e),
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        self::log('error', 'Unhandled exception', $context);
    }

    private static function log(string $level, string $message, array $context): void
    {
        $level = strtolower(trim($level));
        $minLevel = self::minLevel();

        if ((self::LEVELS[$level] ?? 100) < $minLevel) {
            return;
        }

        $logPath = self::logPath();
        self::ensureDirectory(dirname($logPath));

        $payload = [
            'ts' => date('c'),
            'level' => $level,
            'message' => $message,
        ];

        $context = self::redact($context);
        if (!empty($context)) {
            $payload['context'] = $context;
        }

        @file_put_contents($logPath, json_encode($payload, JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
    }

    private static function minLevel(): int
    {
        Env::load();
        $level = strtolower(trim((string) (Env::get('LOG_LEVEL') ?: 'info')));
        return self::LEVELS[$level] ?? self::LEVELS['info'];
    }

    private static function logPath(): string
    {
        Env::load();
        $path = Env::get('LOG_PATH');
        if (is_string($path) && trim($path) !== '') {
            return trim($path);
        }
        return __DIR__ . '/../../logs/app.log';
    }

    private static function ensureDirectory(string $dir): void
    {
        if ($dir === '' || is_dir($dir)) {
            return;
        }
        @mkdir($dir, 0777, true);
    }

    private static function redact(array $context): array
    {
        $redactKeys = [
            'authorization',
            'api_key',
            'openai_api_key',
            'gemini_api_key',
            'key',
            'token',
            'password',
            'pass',
            'db_pass',
        ];

        $out = [];
        foreach ($context as $k => $v) {
            $key = strtolower((string) $k);
            if (in_array($key, $redactKeys, true)) {
                $out[$k] = '[redacted]';
                continue;
            }

            if (is_scalar($v) || $v === null) {
                $out[$k] = $v;
                continue;
            }

            // Avoid huge/recursive dumps; keep it simple.
            $out[$k] = json_decode(json_encode($v), true);
        }
        return $out;
    }
}

