<?php

namespace App\Entity;

use App\Repository\ProjectsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectsRepository::class)]
#[ORM\Table(name: "Projects")]
class Project
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $projectName = null;

    #[ORM\Column(type: "date", nullable: true)]
private?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: "date", nullable: true)]
private?\DateTimeInterface $endDate = null;

    #[ORM\Column(type: "decimal", precision: 12, scale: 2, nullable: true)]
private?string $budget = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
private?int $status = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getProjectName():?string
    {
        return $this->projectName;
    }

    public function setProjectName(?string $projectName): self
    {
        $this->projectName = $projectName;

        return $this;
    }

    public function getStartDate():?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeInterface $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate():?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeInterface $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getBudget():?string
    {
        return $this->budget;
    }

    public function setBudget(?string $budget): self
    {
        $this->budget = $budget;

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
