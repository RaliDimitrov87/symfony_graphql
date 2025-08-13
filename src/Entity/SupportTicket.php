<?php

namespace App\Entity;

use App\Repository\SupportTicketsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SupportTicketsRepository::class)]
#[ORM\Table(name: "SupportTickets")]
class SupportTicket
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Customer::class)]
#[ORM\JoinColumn(name: "CustomerID", referencedColumnName: "id", nullable: true)]
private?Customer $customer = null;

    #[ORM\Column(type: "text", nullable: true)]
private?string $issueDescription = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
private?int $status = null;

    #[ORM\Column(type: "datetime", nullable: true)]
private?\DateTimeInterface $createdAt = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getCustomer():?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): self
    {
        $this->customer = $customer;

        return $this;
    }

    public function getIssueDescription():?string
    {
        return $this->issueDescription;
    }

    public function setIssueDescription(?string $issueDescription): self
    {
        $this->issueDescription = $issueDescription;

        return $this;
    }

    public function getStatus():?int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;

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
