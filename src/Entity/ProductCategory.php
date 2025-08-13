<?php

namespace App\Entity;

use App\Repository\ProductCategoriesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductCategoriesRepository::class)]
#[ORM\Table(name: "ProductCategories")]
class ProductCategory
{
    #[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: "integer")]
private?int $id = null;

    #[ORM\Column(type: "string", length: 100, nullable: true, unique: true)]
private?string $categoryName = null;

    public function getId():?int
    {
        return $this->id;
    }

    public function getCategoryName():?string
    {
        return $this->categoryName;
    }

    public function setCategoryName(?string $categoryName): self
    {
        $this->categoryName = $categoryName;

        return $this;
    }
}
