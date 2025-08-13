<?php

namespace App\Entity;

use App\Repository\SalesOrdersRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalesOrdersRepository::class)]
#[ORM\Table(name: "SalesOrders")]
class SalesOrder
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Customer::class)]
#[ORM\JoinColumn(name: "CustomerID", referencedColumnName: "id", nullable: true)]
private?Customer $customer = null;

    #[ORM\Column(type: "datetime", nullable: true)]
private?\DateTimeInterface $orderDate = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $totalAmount = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
private?int $status = null;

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

    public function getOrderDate():?\DateTimeInterface
    {
        return $this->orderDate;
    }

    public function setOrderDate(?\DateTimeInterface $orderDate): self
    {
        $this->orderDate = $orderDate;

        return $this;
    }

    public function getTotalAmount():?string
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(?string $totalAmount): self
    {
        $this->totalAmount = $totalAmount;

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
