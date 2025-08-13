<?php

namespace App\Entity;

use App\Repository\PurchaseOrderDetailsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PurchaseOrderDetailsRepository::class)]
#[ORM\Table(name: "PurchaseOrderDetails")]
class PurchaseOrderDetail
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: PurchaseOrder::class)]
#[ORM\JoinColumn(name: "PurchaseOrderID", referencedColumnName: "id", nullable: true)]
private?PurchaseOrder $purchaseOrder = null;

    #[ORM\ManyToOne(targetEntity: Product::class)]
#[ORM\JoinColumn(name: "ProductID", referencedColumnName: "id", nullable: true)]
private?Product $product = null;

    #[ORM\Column(type: "integer", nullable: true)]
private?int $quantity = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $unitPrice = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $total = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getPurchaseOrder():?PurchaseOrder
    {
        return $this->purchaseOrder;
    }

    public function setPurchaseOrder(?PurchaseOrder $purchaseOrder): self
    {
        $this->purchaseOrder = $purchaseOrder;

        return $this;
    }

    public function getProduct():?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): self
    {
        $this->product = $product;

        return $this;
    }

    public function getQuantity():?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getUnitPrice():?string
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(?string $unitPrice): self
    {
        $this->unitPrice = $unitPrice;

        return $this;
    }

    public function getTotal():?string
    {
        return $this->total;
    }

    public function setTotal(?string $total): self
    {
        $this->total = $total;

        return $this;
    }
}
