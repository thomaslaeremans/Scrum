<?php

declare(strict_types=1);

namespace App\Data;

use PDO;

class AbstractDataHandler
{
    protected PDO $pdo;

    protected function connectToDB(): void
    {
        $pdo = new PDO("mysql:host=localhost;dbname=prulariacom;charset=utf8", "PHPgebruiker", "PaswoordPHPScrum2020");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->pdo = $pdo;
    }
}
