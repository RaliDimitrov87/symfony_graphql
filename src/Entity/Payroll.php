<?php

namespace App\Entity;

use App\Repository\PayrollRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PayrollRepository::class)]
#[ORM\Table(name: "Payroll")]
class Payroll
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Employee::class)]
#[ORM\JoinColumn(name: "EmployeeID", referencedColumnName: "id", nullable: true)]
private?Employee $employee = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $salary = null;

    #[ORM\Column(type: "date", nullable: true)]
private?\DateTimeInterface $payDate = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getEmployee():?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): self
    {
        $this->employee = $employee;

        return $this;
    }

    public function getSalary():?string
    {
        return $this->salary;
    }

    public function setSalary(?string $salary): self
    {
        $this->salary = $salary;

        return $this;
    }

    public function getPayDate():?\DateTimeInterface
    {
        return $this->payDate;
    }

    public function setPayDate(?\DateTimeInterface $payDate): self
    {
        $this->payDate = $payDate;

        return $this;
    }
}
