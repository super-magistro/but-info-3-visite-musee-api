<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\Trait\LegacyIdTrait;
use App\Repository\ParcoursClassiqueEtapeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParcoursClassiqueEtapeRepository::class)]
#[ApiResource]
class ParcoursClassiqueEtape
{
    use LegacyIdTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'etapes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ParcoursClassique $parcours = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Oeuvre $oeuvre = null;

    #[ORM\Column]
    private ?int $position = null;

    /**
     * @var array|null $personnalisation
     * Stocks the entire "personnalisation" bloc from an "oeuvre" used in a "parcours"
     */
    #[ORM\Column(nullable: true)]
    private ?array $personnalisation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParcours(): ?ParcoursClassique
    {
        return $this->parcours;
    }

    public function setParcours(?ParcoursClassique $parcours): static
    {
        $this->parcours = $parcours;

        return $this;
    }

    public function getOeuvre(): ?Oeuvre
    {
        return $this->oeuvre;
    }

    public function setOeuvre(?Oeuvre $oeuvre): static
    {
        $this->oeuvre = $oeuvre;

        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function getPersonnalisation(): ?array
    {
        return $this->personnalisation;
    }

    public function setPersonnalisation(?array $personnalisation): static
    {
        $this->personnalisation = $personnalisation;

        return $this;
    }
}
