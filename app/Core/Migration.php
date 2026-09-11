<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

abstract class Migration
{
    /**
     * Run the migrations.
     */
    abstract public function up(PDO $db): void;

    /**
     * Reverse the migrations.
     */
    abstract public function down(PDO $db): void;
}
