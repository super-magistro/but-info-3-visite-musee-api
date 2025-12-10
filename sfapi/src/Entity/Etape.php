<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\EtapeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtapeRepository::class)]
#[ApiResource]
class Etape
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $oeuvreId = null;

    #[ORM\ManyToOne(inversedBy: 'etapes')]
    private ?Salle $salle = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Anecdote $premiereAnecdote = null;

    #[ORM\OneToOne(targetEntity: self::class, cascade: ['persist', 'remove'])]
    private ?self $etapeSuivante = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOeuvreId(): ?int
    {
        return $this->oeuvreId;
    }

    public function setOeuvreId(?int $oeuvreId): static
    {
        $this->oeuvreId = $oeuvreId;

        return $this;
    }

    public function getSalle(): ?Salle
    {
        return $this->salle;
    }

    public function setSalle(?Salle $salle): static
    {
        $this->salle = $salle;

        return $this;
    }

    public function getPremiereAnecdote(): ?Anecdote
    {
        return $this->premiereAnecdote;
    }

    public function setPremiereAnecdote(Anecdote $premiereAnecdote): static
    {
        $this->premiereAnecdote = $premiereAnecdote;

        return $this;
    }

    public function getEtapeSuivante(): ?self
    {
        return $this->etapeSuivante;
    }

    public function setEtapeSuivante(?self $etapeSuivante): static
    {
        $this->etapeSuivante = $etapeSuivante;

        return $this;
    }
}
