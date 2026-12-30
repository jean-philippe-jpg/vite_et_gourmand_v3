<?php

namespace App\Entity;

use App\Repository\HoraireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HoraireRepository::class)]
class Horaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $ouvert = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $fermer = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOuvert(): ?\DateTime
    {
        return $this->ouvert;
    }

    public function setOuvert(\DateTime $ouvert): static
    {
        $this->ouvert = $ouvert;

        return $this;
    }

    public function getFermer(): ?\DateTime
    {
        return $this->fermer;
    }

    public function setFermer(\DateTime $fermer): static
    {
        $this->fermer = $fermer;

        return $this;
    }
}
