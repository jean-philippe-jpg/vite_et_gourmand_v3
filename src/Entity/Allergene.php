<?php

namespace App\Entity;

use App\Repository\AllergeneRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AllergeneRepository::class)]
class Allergene
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $titre = null;

    #[ORM\ManyToOne(inversedBy: 'allergenes')]
    private ?entree $entree = null;

    #[ORM\ManyToOne(inversedBy: 'allergenes')]
    private ?plat $plat = null;

    #[ORM\ManyToOne(inversedBy: 'allergenes')]
    private ?dessert $dessert = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getEntree(): ?entree
    {
        return $this->entree;
    }

    public function setEntree(?entree $entree): static
    {
        $this->entree = $entree;

        return $this;
    }

    public function getPlat(): ?plat
    {
        return $this->plat;
    }

    public function setPlat(?plat $plat): static
    {
        $this->plat = $plat;

        return $this;
    }

    public function getDessert(): ?dessert
    {
        return $this->dessert;
    }

    public function setDessert(?dessert $dessert): static
    {
        $this->dessert = $dessert;

        return $this;
    }
}
