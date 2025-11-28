<?php
// App/Data/AbstractDataHandler.php

declare(strict_types=1);

namespace App\Data;

use PDO;

abstract class AbstractDataHandler
{
    private const DB_DNS = "mysql:host=localhost;port=3307;dbname=prulariacom;charset=utf8";
    private const DB_USERNAME = "PHPgebruiker";
    private const DB_PASSWORD = "PaswoordPHPScrum2020";

    protected ?PDO $pdo;

    protected function connectToDB(): void
    {
        $this->pdo = new PDO(
            self::DB_DNS,
            self::DB_USERNAME,
            self::DB_PASSWORD
        );
    }
    protected function disconnect(): void
    {
        // Closing a PDO connection is simply setting the variable to null
        $this->pdo = null;
    }
}
