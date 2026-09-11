<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

abstract class Seeder
{
    /**
     * Run the database seeds.
     */
    abstract public function run(PDO $db): void;
}
