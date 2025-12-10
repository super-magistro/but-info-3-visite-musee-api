<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\AnecdoteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnecdoteRepository::class)]
#[ApiResource]
class Anecdote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Contenu $premierContenu = null;

    #[ORM\OneToOne(targetEntity: self::class, cascade: ['persist', 'remove'])]
    private ?self $anecdoteSuivante = null;

    #[ORM\OneToOne(inversedBy: 'anecdote', cascade: ['persist', 'remove'])]
    private ?Quiz $quiz = null;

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

    public function getPremierContenu(): ?Contenu
    {
        return $this->premierContenu;
    }

    public function setPremierContenu(Contenu $premierContenu): static
    {
        $this->premierContenu = $premierContenu;

        return $this;
    }

    public function getAnecdoteSuivante(): ?self
    {
        return $this->anecdoteSuivante;
    }

    public function setAnecdoteSuivante(?self $anecdoteSuivante): static
    {
        $this->anecdoteSuivante = $anecdoteSuivante;

        return $this;
    }

    public function getQuiz(): ?Quiz
    {
        return $this->quiz;
    }

    public function setQuiz(?Quiz $quiz): static
    {
        $this->quiz = $quiz;

        return $this;
    }
}
