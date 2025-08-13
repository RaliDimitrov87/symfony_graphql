<?php

namespace App\Entity;

use App\Repository\ExpenseReportsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExpenseReportsRepository::class)]
#[ORM\Table(name: "expense_reports")]
class ExpenseReport
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "integer", nullable: true)]
private?int $employee_id = null; // Assuming this refers to Employee.id, but no FK defined

    #[ORM\Column(type: "date", nullable: true)]
private?\DateTimeInterface $report_date = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $total_amount = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getEmployeeId():?int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(?int $employee_id): self
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    public function getReportDate():?\DateTimeInterface
    {
        return $this->report_date;
    }

    public function setReportDate(?\DateTimeInterface $report_date): self
    {
        $this->report_date = $report_date;

        return $this;
    }

    public function getTotalAmount():?string
    {
        return $this->total_amount;
    }

    public function setTotalAmount(?string $total_amount): self
    {
        $this->total_amount = $total_amount;

        return $this;
    }
}
