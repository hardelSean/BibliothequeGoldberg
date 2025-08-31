<?php

namespace App\Entity;

use App\Repository\AuthorRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AuthorRepository::class)]
class Author
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $PrenomNom = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrenomNom(): ?string
    {
        return $this->PrenomNom;
    }

    public function setPrenomNom(string $PrenomNom): static
    {
        $this->PrenomNom = $PrenomNom;

        return $this;
    }
}
