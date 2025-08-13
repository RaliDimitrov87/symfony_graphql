<?php

namespace App\Entity;

use App\Repository\SystemReportsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SystemReportsRepository::class)]
#[ORM\Table(name: "SystemReports")]
class SystemReport
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $reportName = null;

    #[ORM\Column(type: "datetime", nullable: true)]
private?\DateTimeInterface $createdAt = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getReportName():?string
    {
        return $this->reportName;
    }

    public function setReportName(?string $reportName): self
    {
        $this->reportName = $reportName;

        return $this;
    }

    public function getCreatedAt():?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
