<?php

namespace App\Entity;

use App\Repository\PaymentsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentsRepository::class)]
#[ORM\Table(name: "Payments")]
class Payment
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Invoice::class)]
    #[ORM\JoinColumn(name: "InvoiceID", referencedColumnName: "id", nullable: true)]
    private?Invoice $invoice = null;

    #[ORM\Column(type: "datetime", nullable: true)]
    private?\DateTimeInterface $paymentDate = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
    private?string $amount = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
    private?int $paymentMethod = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getInvoice():?Invoice
    {
        return $this->invoice;
    }

    public function setInvoice(?Invoice $invoice): self
    {
        $this->invoice = $invoice;

        return $this;
    }

    public function getPaymentDate():?\DateTimeInterface
    {
        return $this->paymentDate;
    }

    public function setPaymentDate(?\DateTimeInterface $paymentDate): self
    {
        $this->paymentDate = $paymentDate;

        return $this;
    }

    public function getAmount():?string
    {
        return $this->amount;
    }

    public function setAmount(?string $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function getPaymentMethod():?int
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(int $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;

        return $this;
    }
}
