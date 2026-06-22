<?php
namespace App\Entity;

class Gestionnaire
{
    private int $id = 0;
    private string $email = '';
    private string $password = '';

    public function __construct() {}

    public function getId(): int { return $this->id; }
    public function setId(int $id): self { $this->id = $id; return $this; }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }

    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): self { $this->password = $password; return $this; }
}