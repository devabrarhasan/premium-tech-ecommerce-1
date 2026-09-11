<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

class ErrorHandler
{
    private static bool $registered = false;

    public static function register(): void
    {
        if (self::$registered) {
            return;
        }

        self::$registered = true;

        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function handleError(int $severity, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }

        self::log("ERROR [{$severity}]: {$message} in {$file}:{$line}");

        if (config('app.debug', false)) {
            // In debug mode, throw ErrorException so it gets rendered with stack trace
            throw new \ErrorException($message, 0, $severity, $file, $line);
        }

        return true;
    }

    public static function handleException(Throwable $e): void
    {
        self::log("UNCAUGHT EXCEPTION: " . $e->getMessage() . "\n" . $e->getTraceAsString());

        $debug = (bool) config('app.debug', false);
        $isJson = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        $isJson = $isJson || (isset($_SERVER['CONTENT_TYPE']) && str_contains(strtolower($_SERVER['CONTENT_TYPE']), 'application/json'));

        if (!headers_sent()) {
            http_response_code(500);
        }

        if ($isJson) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'status' => 'error',
                'code' => 500,
                'message' => $debug ? $e->getMessage() : 'An internal server error occurred.',
                'trace' => $debug ? explode("\n", $e->getTraceAsString()) : null,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        header('Content-Type: text/html; charset=UTF-8');
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>500 - Application Error</title>
            <style>
                body {
                    background: #0B0D10;
                    color: #F6F7F9;
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
                    padding: 40px 20px;
                    display: flex;
                    justify-content: center;
                }
                .error-box {
                    max-width: 760px;
                    width: 100%;
                    background: #111318;
                    border: 1px solid #1F242D;
                    border-radius: 16px;
                    padding: 32px;
                    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
                }
                .badge {
                    display: inline-block;
                    background: rgba(239, 68, 68, 0.15);
                    color: #F87171;
                    border: 1px solid rgba(239, 68, 68, 0.3);
                    padding: 4px 10px;
                    border-radius: 9999px;
                    font-size: 12px;
                    font-weight: 600;
                    margin-bottom: 16px;
                }
                h1 { font-size: 24px; margin-bottom: 12px; }
                p { color: #8B919C; line-height: 1.6; margin-bottom: 20px; }
                pre {
                    background: #060709;
                    padding: 16px;
                    border-radius: 8px;
                    border: 1px solid #1F242D;
                    overflow-x: auto;
                    color: #E5E7EB;
                    font-size: 13px;
                }
            </style>
        </head>
        <body>
            <div class="error-box">
                <div class="badge">Server Error 500</div>
                <h1>Something went wrong</h1>
                <p><?= $debug ? htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') : 'An unexpected error occurred while processing your request. Please try again later.' ?></p>
                <?php if ($debug): ?>
                    <pre><?= htmlspecialchars($e->getFile() . ':' . $e->getLine() . "\n\n" . $e->getTraceAsString(), ENT_QUOTES, 'UTF-8') ?></pre>
                <?php endif; ?>
            </div>
        </body>
        </html>
        <?php
        exit;
    }

    public static function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error !== null && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE], true)) {
            self::log("FATAL SHUTDOWN ERROR: {$error['message']} in {$error['file']}:{$error['line']}");
            self::handleException(new \ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line']));
        }
    }

    private static function log(string $message): void
    {
        $logDir = ROOT_PATH . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $logFile = $logDir . '/app.log';
        $timestamp = date('Y-m-d H:i:s');
        @file_put_contents($logFile, "[{$timestamp}] {$message}\n", FILE_APPEND);
    }
}
