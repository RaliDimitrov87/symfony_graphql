<?php

namespace App\Entity;

use App\Repository\SuppliersRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SuppliersRepository::class)]
#[ORM\Table(name: "Suppliers")]
class Supplier
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $supplierName = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $contactName = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $contactEmail = null;

    #[ORM\Column(type: "string", length: 20, nullable: true)]
private?string $phone = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getSupplierName():?string
    {
        return $this->supplierName;
    }

    public function setSupplierName(?string $supplierName): self
    {
        $this->supplierName = $supplierName;

        return $this;
    }

    public function getContactName():?string
    {
        return $this->contactName;
    }

    public function setContactName(?string $contactName): self
    {
        $this->contactName = $contactName;

        return $this;
    }

    public function getContactEmail():?string
    {
        return $this->contactEmail;
    }

    public function setContactEmail(?string $contactEmail): self
    {
        $this->contactEmail = $contactEmail;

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
}
