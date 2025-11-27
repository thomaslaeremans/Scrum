<?php

require_once './App/Data/AbstractDataHandler.php';

class TestConnection extends App\Data\AbstractDataHandler
{
    public function test()
    {
        try {
            $this->connectToDB();
            echo "Connected successfully.\n";

            // Test a simple query
            $stmt = $this->pdo->query("select straat from adressen where actief = 1");
            $result = $stmt->fetchColumn();

            echo "Test query result: {$result}\n";
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage() . "\n";
        }
    }
}

$test = new TestConnection();
$test->test();
