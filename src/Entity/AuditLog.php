<?php

namespace App\Entity;

use App\Repository\AuditLogsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AuditLogsRepository::class)]
#[ORM\Table(name: "AuditLogs")]
class AuditLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: "UserID", referencedColumnName: "id", nullable: true)]
    private?User $user = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private?string $action = null;

    #[ORM\Column(type: "datetime", nullable: true)]
    private?\DateTimeInterface $timestamp = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getUser():?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getAction():?string
    {
        return $this->action;
    }

    public function setAction(?string $action): self
    {
        $this->action = $action;

        return $this;
    }

    public function getTimestamp():?\DateTimeInterface
    {
        return $this->timestamp;
    }

    public function setTimestamp(?\DateTimeInterface $timestamp): self
    {
        $this->timestamp = $timestamp;

        return $this;
    }
}
