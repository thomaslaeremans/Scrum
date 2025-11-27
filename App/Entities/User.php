<?php
namespace App\Entities;

class User
{
    private ?int $id;
    private string $email;
    private string $password;

    private function __construct(string $email, string $password, ?int $id)
    {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
    }

    public static function create(string $email, string $password, ?int $id = null): User
    {
        return new User($email, $password, $id);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->email;
    }
    public function getPassword(): string
    {
        return $this->password;
    }
}
