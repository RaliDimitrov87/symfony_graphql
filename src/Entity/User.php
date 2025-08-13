<?php

namespace App\Entity;

use App\Repository\UsersRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsersRepository::class)]
#[ORM\Table(name: "Users")]
class User
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 50, unique: true)]
private?string $username = null;

    #[ORM\Column(type: "string", length: 255)]
private?string $passwordHash = null;

    #[ORM\Column(type: "string", length: 100, unique: true)]
private?string $email = null;

    #[ORM\Column(type: "string", length: 50)]
private?string $role = null; // Note: This is a string, not a foreign key to UserRoles

    #[ORM\Column(type: "datetime", nullable: true)]
private?\DateTimeInterface $createdAt = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getUsername():?string
    {
        return $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;

        return $this;
    }

    public function getPasswordHash():?string
    {
        return $this->passwordHash;
    }

    public function setPasswordHash(string $passwordHash): self
    {
        $this->passwordHash = $passwordHash;

        return $this;
    }

    public function getEmail():?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getRole():?string
    {
        return $this->role;
    }

    public function setRole(string $role): self
    {
        $this->role = $role;

        return $this;
    }

    public function getCreatedAt():?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
