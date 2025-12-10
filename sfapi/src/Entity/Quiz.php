<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\QuizRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: QuizRepository::class)]
#[ApiResource]
class Quiz
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    private ?string $question = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?Indice $indice = null;

    /**
     * @var Collection<int, Indice>
     */
    #[ORM\OneToMany(targetEntity: Indice::class, mappedBy: 'quiz', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $indicesBonus;

    /**
     * @var Collection<int, Reponse>
     */
    #[ORM\OneToMany(targetEntity: Reponse::class, mappedBy: 'quiz', orphanRemoval: true)]
    private Collection $reponses;

    #[ORM\OneToOne(mappedBy: 'quiz', cascade: ['persist', 'remove'])]
    private ?Anecdote $anecdote = null;

    public function __construct()
    {
        $this->indices_bonus = new ArrayCollection();
        $this->reponses = new ArrayCollection();
    }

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

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(string $question): static
    {
        $this->question = $question;

        return $this;
    }

    public function getIndice(): ?Indice
    {
        return $this->indice;
    }

    public function setIndice(?Indice $indice): static
    {
        $this->indice = $indice;

        return $this;
    }

    /**
     * @return Collection<int, Indice>
     */
    public function getIndicesBonus(): Collection
    {
        return $this->indicesBonus;
    }

    public function addIndicesBonus(Indice $indicesBonus): static
    {
        if (!$this->indices_bonus->contains($indicesBonus)) {
            $this->indices_bonus->add($indicesBonus);
            $indicesBonus->setQuiz($this);
        }

        return $this;
    }

    public function removeIndicesBonu(Indice $indicesBonus): static
    {
        if ($this->indices_bonus->removeElement($indicesBonus)) {
            // set the owning side to null (unless already changed)
            if ($indicesBonus->getQuiz() === $this) {
                $indicesBonus->setQuiz(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Reponse>
     */
    public function getReponses(): Collection
    {
        return $this->reponses;
    }

    public function addReponse(Reponse $reponse): static
    {
        if (!$this->reponses->contains($reponse)) {
            $this->reponses->add($reponse);
            $reponse->setQuiz($this);
        }

        return $this;
    }

    public function removeReponse(Reponse $reponse): static
    {
        if ($this->reponses->removeElement($reponse)) {
            // set the owning side to null (unless already changed)
            if ($reponse->getQuiz() === $this) {
                $reponse->setQuiz(null);
            }
        }

        return $this;
    }

    public function getAnecdote(): ?Anecdote
    {
        return $this->anecdote;
    }

    public function setAnecdote(?Anecdote $anecdote): static
    {
        // unset the owning side of the relation if necessary
        if ($anecdote === null && $this->anecdote !== null) {
            $this->anecdote->setQuiz(null);
        }

        // set the owning side of the relation if necessary
        if ($anecdote !== null && $anecdote->getQuiz() !== $this) {
            $anecdote->setQuiz($this);
        }

        $this->anecdote = $anecdote;

        return $this;
    }
}
