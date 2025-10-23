<?php

namespace App\Entity;

use App\Repository\FermeMohamedYassinEssalahRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FermeMohamedYassinEssalahRepository::class)]
class FermeMohamedYassinEssalah
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $nbr = null;

    /**
     * @var Collection<int, AnimalMohamedYassinEssalah>
     */
    #[ORM\OneToMany(targetEntity: AnimalMohamedYassinEssalah::class, mappedBy: 'ferme')]
    private Collection $animal;

    public function __construct()
    {
        $this->animal = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNbr(): ?int
    {
        return $this->nbr;
    }

    public function setNbr(int $nbr): static
    {
        $this->nbr = $nbr;

        return $this;
    }

    /**
     * @return Collection<int, AnimalMohamedYassinEssalah>
     */
    public function getAnimal(): Collection
    {
        return $this->animal;
    }

    public function addAnimal(AnimalMohamedYassinEssalah $animal): static
    {
        if (!$this->animal->contains($animal)) {
            $this->animal->add($animal);
            $animal->setFerme($this);
        }

        return $this;
    }

    public function removeAnimal(AnimalMohamedYassinEssalah $animal): static
    {
        if ($this->animal->removeElement($animal)) {
            // set the owning side to null (unless already changed)
            if ($animal->getFerme() === $this) {
                $animal->setFerme(null);
            }
        }

        return $this;
    }
}
