<?php

namespace App\Entity;

use App\Repository\StockMovementsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StockMovementsRepository::class)]
#[ORM\Table(name: "StockMovements")]
class StockMovement
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Product::class)]
#[ORM\JoinColumn(name: "ProductID", referencedColumnName: "id", nullable: true)]
private?Product $product = null;

    #[ORM\Column(type: "integer", nullable: true)]
private?int $quantityChange = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
private?int $movementType = null;

    #[ORM\Column(type: "datetime", nullable: true)]
private?\DateTimeInterface $movementDate = null;

    public function getId():?int
    {
        return $this->id;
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

    public function getQuantityChange():?int
    {
        return $this->quantityChange;
    }

    public function setQuantityChange(?int $quantityChange): self
    {
        $this->quantityChange = $quantityChange;

        return $this;
    }

    public function getMovementType():?int
    {
        return $this->movementType;
    }

    public function setMovementType(int $movementType): self
    {
        $this->movementType = $movementType;

        return $this;
    }

    public function getMovementDate():?\DateTimeInterface
    {
        return $this->movementDate;
    }

    public function setMovementDate(?\DateTimeInterface $movementDate): self
    {
        $this->movementDate = $movementDate;

        return $this;
    }
}
