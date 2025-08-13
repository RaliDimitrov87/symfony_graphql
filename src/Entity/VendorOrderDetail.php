<?php

namespace App\Entity;

use App\Repository\VendorOrderDetailsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VendorOrderDetailsRepository::class)]
#[ORM\Table(name: "vendor_order_details")]
class VendorOrderDetail
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "integer", nullable: true)]
private?int $vendor_order_id = null; // Assuming this refers to PurchaseOrder.id, but no FK defined

    #[ORM\Column(type: "integer", nullable: true)]
private?int $product_id = null; // Assuming this refers to Product.id, but no FK defined

    #[ORM\Column(type: "integer", nullable: true)]
private?int $quantity = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $price = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getVendorOrderId():?int
    {
        return $this->vendor_order_id;
    }

    public function setVendorOrderId(?int $vendor_order_id): self
    {
        $this->vendor_order_id = $vendor_order_id;

        return $this;
    }

    public function getProductId():?int
    {
        return $this->product_id;
    }

    public function setProductId(?int $product_id): self
    {
        $this->product_id = $product_id;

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

    public function getPrice():?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): self
    {
        $this->price = $price;

        return $this;
    }
}
