<?php

namespace App\Entity;

use App\Repository\CustomersRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CustomersRepository::class)]
#[ORM\Table(name: "Customers")]
class Customer
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $customerName = null;

    #[ORM\Column(type: "string", length: 100, nullable: true, unique: true)]
private?string $email = null;

    #[ORM\Column(type: "string", length: 20, nullable: true)]
private?string $phone = null;

    #[ORM\Column(type: "text", nullable: true)]
private?string $address = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getCustomerName():?string
    {
        return $this->customerName;
    }

    public function setCustomerName(?string $customerName): self
    {
        $this->customerName = $customerName;

        return $this;
    }

    public function getEmail():?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone():?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getAddress():?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }
}
