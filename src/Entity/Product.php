<?php

namespace App\Entity;

use App\Repository\ProductsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductsRepository::class)]
#[ORM\Table(name: "Products")]
class Product
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $productName = null;

    #[ORM\Column(type: "string", length: 50, nullable: true, unique: true)]
private?string $sKU = null;

    #[ORM\ManyToOne(targetEntity: ProductCategory::class)]
#[ORM\JoinColumn(name: "CategoryID", referencedColumnName: "id", nullable: true)]
private?ProductCategory $category = null;

    #[ORM\ManyToOne(targetEntity: Supplier::class)]
#[ORM\JoinColumn(name: "SupplierID", referencedColumnName: "id", nullable: true)]
private?Supplier $supplier = null;

    #[ORM\Column(type: "integer", nullable: true)]
private?int $quantity = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $price = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getProductName():?string
    {
        return $this->productName;
    }

    public function setProductName(?string $productName): self
    {
        $this->productName = $productName;

        return $this;
    }

    public function getSKU():?string
    {
        return $this->sKU;
    }

    public function setSKU(?string $sKU): self
    {
        $this->sKU = $sKU;

        return $this;
    }

    public function getCategory():?ProductCategory
    {
        return $this->category;
    }

    public function setCategory(?ProductCategory $category): self
    {
        $this->category = $category;

        return $this;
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
