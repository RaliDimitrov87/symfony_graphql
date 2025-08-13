<?php

namespace App\Entity;

use App\Repository\PurchaseOrdersRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PurchaseOrdersRepository::class)]
#[ORM\Table(name: "PurchaseOrders")]
class PurchaseOrder
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Supplier::class)]
#[ORM\JoinColumn(name: "SupplierID", referencedColumnName: "id", nullable: true)]
private?Supplier $supplier = null;

    #[ORM\Column(type: "datetime", nullable: true)]
private?\DateTimeInterface $orderDate = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
private?int $status = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getSupplier():?Supplier
    {
        return $this->supplier;
    }

    public function setSupplier(?Supplier $supplier): self
    {
        $this->supplier = $supplier;

        return $this;
    }

    public function getOrderDate():?\DateTimeInterface
    {
        return $this->orderDate;
    }

    public function setOrderDate(?\DateTimeInterface $orderDate): self
    {
        $this->orderDate = $orderDate;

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
}
