<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/app/Utils/Logger.php';

// Set application timezone early (affects logs, dates, etc.)
require_once __DIR__ . '/app/Utils/Env.php';
Env::load();
$tz = Env::get('TIMEZONE') ?: 'UTC';
if (is_string($tz) && trim($tz) !== '') {
    @date_default_timezone_set(trim($tz));
}

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    // Respect @-suppression
    if (!(error_reporting() & $severity)) {
        return false;
    }
    Logger::error('PHP error', [
        'severity' => $severity,
        'message' => $message,
        'file' => $file,
        'line' => $line,
    ]);
    return false; // allow PHP's internal handler too
});

set_exception_handler(function (Throwable $e): void {
    Logger::exception($e);
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Internal server error']);
});

register_shutdown_function(function (): void {
    $err = error_get_last();
    if (!$err) {
        return;
    }
    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
    if (in_array($err['type'] ?? 0, $fatalTypes, true)) {
        Logger::error('PHP fatal error', $err);
    }
});
require_once __DIR__ . '/routes.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$method = $_SERVER['REQUEST_METHOD'];

$base = '/ai_quiz_builder';

if (strpos($uri,$base)===0) {
    $uri = substr($uri, strlen($base));
}

route($uri,$method);
