<?php

namespace App\Entity;

use App\Repository\EmployeesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeesRepository::class)]
#[ORM\Table(name: "Employees")]
class Employee
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
private?string $firstName = null;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
private?string $lastName = null;

    #[ORM\Column(type: "string", length: 100, nullable: true, unique: true)]
private?string $email = null;

    #[ORM\Column(type: "string", length: 20, nullable: true)]
private?string $phone = null;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
private?string $jobTitle = null;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
private?string $department = null;

    #[ORM\Column(type: "date", nullable: true)]
private?\DateTimeInterface $hireDate = null;

    #[ORM\Column(type: "decimal", precision: 10, scale: 2, nullable: true)]
private?string $salary = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getFirstName():?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName():?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getEmail():?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone():?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getJobTitle():?string
    {
        return $this->jobTitle;
    }

    public function setJobTitle(?string $jobTitle): self
    {
        $this->jobTitle = $jobTitle;

        return $this;
    }

    public function getDepartment():?string
    {
        return $this->department;
    }

    public function setDepartment(?string $department): self
    {
        $this->department = $department;

        return $this;
    }

    public function getHireDate():?\DateTimeInterface
    {
        return $this->hireDate;
    }

    public function setHireDate(?\DateTimeInterface $hireDate): self
    {
        $this->hireDate = $hireDate;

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
}
