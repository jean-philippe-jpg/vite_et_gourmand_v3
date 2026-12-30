<?php

namespace App\Entity;

use App\Repository\MenuRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MenuRepository::class)]
class Menu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $titre = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $prix = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $exigence = null;

    #[ORM\ManyToOne(inversedBy: 'menus')]
    private ?Regime $regime = null;

    #[ORM\ManyToOne(inversedBy: 'menu')]
    private ?Theme $theme = null;

    #[ORM\ManyToOne(inversedBy: 'menu')]
    private ?entree $entree = null;

    #[ORM\ManyToOne(inversedBy: 'menu')]
    private ?plat $plat = null;

    #[ORM\ManyToOne(inversedBy: 'menu')]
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

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPrix(): ?int
    {
        return $this->prix;
    }

    public function setPrix(int $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getExigence(): ?string
    {
        return $this->exigence;
    }

    public function setExigence(string $exigence): static
    {
        $this->exigence = $exigence;

        return $this;
    }

    public function getRegime(): ?Regime
    {
        return $this->regime;
    }

    public function setRegime(?Regime $regime): static
    {
        $this->regime = $regime;

        return $this;
    }

    public function getTheme(): ?Theme
    {
        return $this->theme;
    }

    public function setTheme(?Theme $theme): static
    {
        $this->theme = $theme;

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
