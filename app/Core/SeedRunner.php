<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

class SeedRunner
{
    private PDO $db;
    private string $seedersPath;

    public function __construct(?PDO $db = null, ?string $seedersPath = null)
    {
        $this->db = $db ?? Database::getConnection();
        $this->seedersPath = $seedersPath ?? ROOT_PATH . '/database/seeders';
    }

    /**
     * Run all seeders or a specific seeder class.
     *
     * @param string|null $specificSeeder
     * @return array<string> List of executed seeder classes
     */
    public function run(?string $specificSeeder = null): array
    {
        $ran = [];

        if ($specificSeeder !== null) {
            $this->executeSeeder($specificSeeder);
            $ran[] = $specificSeeder;
            return $ran;
        }

        // Run master DatabaseSeeder if present
        $masterFile = $this->seedersPath . '/DatabaseSeeder.php';
        if (file_exists($masterFile)) {
            require_once $masterFile;
            $master = new \DatabaseSeeder();
            $master->run($this->db);
            $ran[] = 'DatabaseSeeder';
            return $ran;
        }

        // Otherwise scan all files in database/seeders/
        $files = scandir($this->seedersPath) ?: [];
        foreach ($files as $file) {
            if (str_ends_with($file, '.php') && $file !== 'DatabaseSeeder.php') {
                $filePath = $this->seedersPath . '/' . $file;
                require_once $filePath;
                $className = str_replace('.php', '', $file);
                $this->executeSeeder($className);
                $ran[] = $className;
            }
        }

        return $ran;
    }

    private function executeSeeder(string $className): void
    {
        $file = $this->seedersPath . '/' . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
        }

        if (!class_exists($className)) {
            throw new RuntimeException("Seeder class [{$className}] not found");
        }

        $seeder = new $className();
        if (!$seeder instanceof Seeder) {
            throw new RuntimeException("Seeder [{$className}] must extend App\\Core\\Seeder");
        }

        $seeder->run($this->db);
    }
}
