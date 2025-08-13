<?php

namespace App\Entity;

use App\Repository\BudgetsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BudgetsRepository::class)]
#[ORM\Table(name: "budgets")]
class Budget
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "integer", nullable: true)]
private?int $department_id = null;

    #[ORM\Column(type: "integer", nullable: true)]
private?int $fiscal_year = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $amount = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getDepartmentId():?int
    {
        return $this->department_id;
    }

    public function setDepartmentId(?int $department_id): self
    {
        $this->department_id = $department_id;

        return $this;
    }

    public function getFiscalYear():?int
    {
        return $this->fiscal_year;
    }

    public function setFiscalYear(?int $fiscal_year): self
    {
        $this->fiscal_year = $fiscal_year;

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
}
