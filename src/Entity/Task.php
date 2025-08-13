<?php

namespace App\Entity;

use App\Repository\TasksRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TasksRepository::class)]
#[ORM\Table(name: "Tasks")]
class Task
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: Project::class)]
#[ORM\JoinColumn(name: "ProjectID", referencedColumnName: "id", nullable: true)]
private?Project $project = null;

    #[ORM\ManyToOne(targetEntity: Employee::class)]
#[ORM\JoinColumn(name: "AssignedTo", referencedColumnName: "id", nullable: true)]
private?Employee $assignedTo = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
private?string $taskName = null;

    #[ORM\Column(type: "date", nullable: true)]
private?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: "date", nullable: true)]
private?\DateTimeInterface $dueDate = null;

    #[ORM\Column(type: "smallint", options: ["default" => 0])]
private?int $status = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getProject():?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): self
    {
        $this->project = $project;

        return $this;
    }

    public function getAssignedTo():?Employee
    {
        return $this->assignedTo;
    }

    public function setAssignedTo(?Employee $assignedTo): self
    {
        $this->assignedTo = $assignedTo;

        return $this;
    }

    public function getTaskName():?string
    {
        return $this->taskName;
    }

    public function setTaskName(?string $taskName): self
    {
        $this->taskName = $taskName;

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

    public function getDueDate():?\DateTimeInterface
    {
        return $this->dueDate;
    }

    public function setDueDate(?\DateTimeInterface $dueDate): self
    {
        $this->dueDate = $dueDate;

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
