<?php

namespace App\Entity;

use App\Repository\LeadsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LeadsRepository::class)]
#[ORM\Table(name: "Leads")]
class Lead
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Customer::class)]
#[ORM\JoinColumn(name: "CustomerID", referencedColumnName: "id", nullable: true)]
private?Customer $customer = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $leadSource = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
private?int $status = null;

    #[ORM\Column(type: "text", nullable: true)]
private?string $notes = null;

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

    public function getLeadSource():?string
    {
        return $this->leadSource;
    }

    public function setLeadSource(?string $leadSource): self
    {
        $this->leadSource = $leadSource;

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

    public function getNotes():?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;

        return $this;
    }
}
