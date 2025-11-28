<?php
namespace App\Entities;

class User
{
    private ?int $id;
    private string $name;
    private string $password;

    private function __construct(string $name, string $password, ?int $id)
    {
        $this->id = $id;
        $this->name = $name;
        $this->password = $password;
    }

    public static function create(string $name, string $password, ?int $id = null): User
    {
        return new User($name, $password, $id);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getPassword(): string
    {
        return $this->password;
    }
}
