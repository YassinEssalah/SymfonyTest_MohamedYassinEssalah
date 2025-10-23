<?php

namespace App\Entity;

use App\Repository\AnimalMohamedYassinEssalahRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnimalMohamedYassinEssalahRepository::class)]
class AnimalMohamedYassinEssalah
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $sexe = null;

    #[ORM\ManyToOne(inversedBy: 'animal')]
    #[ORM\JoinColumn(nullable: false)]
    private ?FermeMohamedYassinEssalah $ferme = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getFerme(): ?FermeMohamedYassinEssalah
    {
        return $this->ferme;
    }

    public function setFerme(?FermeMohamedYassinEssalah $ferme): static
    {
        $this->ferme = $ferme;

        return $this;
    }
}
