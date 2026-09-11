<?php

declare(strict_types=1);

/**
 * CLI Tool for Database Migrations and Seeders
 */

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');

$command = $argv[1] ?? 'help';

echo "--------------------------------------------------------\n";
echo " Premium Tech Database Management CLI Tool\n";
echo "--------------------------------------------------------\n";

try {
    switch ($command) {
        case 'test-connection':
            $db = \App\Core\Database::getConnection();
            $version = $db->getAttribute(PDO::ATTR_SERVER_VERSION);
            $dbName = config('database.connections.mysql.database');
            echo " [OK] Database connected successfully!\n";
            echo "      Server Version: {$version}\n";
            echo "      Database Name:  {$dbName}\n";
            break;

        case 'migrate':
            $migrator = new \App\Core\Migrator();
            $ran = $migrator->migrate();
            if (empty($ran)) {
                echo " [INFO] Nothing to migrate. Everything is up to date.\n";
            } else {
                echo " [SUCCESS] Migrations executed successfully:\n";
                foreach ($ran as $m) {
                    echo "   - {$m}\n";
                }
            }
            break;

        case 'rollback':
            $migrator = new \App\Core\Migrator();
            $rolledBack = $migrator->rollback();
            if (empty($rolledBack)) {
                echo " [INFO] No migration batch to rollback.\n";
            } else {
                echo " [SUCCESS] Migrations rolled back:\n";
                foreach ($rolledBack as $m) {
                    echo "   - {$m}\n";
                }
            }
            break;

        case 'status':
            $migrator = new \App\Core\Migrator();
            $status = $migrator->status();
            echo sprintf(" %-50s | %-8s | %-5s | %-19s\n", "Migration", "Ran?", "Batch", "Executed At");
            echo str_repeat("-", 88) . "\n";
            foreach ($status as $s) {
                echo sprintf(
                    " %-50s | %-8s | %-5s | %-19s\n",
                    substr($s['migration'], 0, 50),
                    $s['ran'] ? 'YES' : 'NO',
                    $s['batch'] ?? '-',
                    $s['executed_at'] ?? '-'
                );
            }
            break;

        case 'seed':
            $runner = new \App\Core\SeedRunner();
            $seeder = $argv[2] ?? null;
            $ran = $runner->run($seeder);
            if (empty($ran)) {
                echo " [INFO] No seeders found or executed.\n";
            } else {
                echo " [SUCCESS] Seeders executed successfully:\n";
                foreach ($ran as $s) {
                    echo "   - {$s}\n";
                }
            }
            break;

        default:
            echo " Usage: php database/manage.php [command]\n\n";
            echo " Available commands:\n";
            echo "   test-connection   Test MySQL connection and verify credentials\n";
            echo "   migrate           Run all outstanding migrations\n";
            echo "   rollback          Rollback the last migration batch\n";
            echo "   status            Show current migration execution status\n";
            echo "   seed [name]       Execute database seeders\n";
            break;
    }
} catch (\Throwable $e) {
    echo " [ERROR] " . $e->getMessage() . "\n";
    exit(1);
}

echo "--------------------------------------------------------\n";
