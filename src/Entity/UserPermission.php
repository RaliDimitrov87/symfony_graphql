<?php

namespace App\Entity;

use App\Repository\UserPermissionsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserPermissionsRepository::class)]
#[ORM\Table(name: "UserPermissions")]
class UserPermission
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\ManyToOne(targetEntity: UserRole::class)]
#[ORM\JoinColumn(name: "RoleID", referencedColumnName: "id", nullable: true)]
private?UserRole $role = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
private?string $permissionName = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getRole():?UserRole
    {
        return $this->role;
    }

    public function setRole(?UserRole $role): self
    {
        $this->role = $role;

        return $this;
    }

    public function getPermissionName():?string
    {
        return $this->permissionName;
    }

    public function setPermissionName(?string $permissionName): self
    {
        $this->permissionName = $permissionName;

        return $this;
    }
}
