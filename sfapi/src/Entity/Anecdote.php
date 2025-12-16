<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\AnecdoteRepository;
use App\Security\SecureRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: AnecdoteRepository::class)]
#[ApiResource(
    description: "Les anecdotes des étapes",
    operations: [
        new Get(
            security: SecureRules::USER_READ,
            securityMessage: SecureRules::MSG_USER_READ
        ),
        new GetCollection(
            security: SecureRules::USER_READ,
            securityMessage: SecureRules::MSG_USER_READ
        ),
        new Post(
            security: SecureRules::PARCOURS_CREATE,
            securityMessage: SecureRules::MSG_PARCOURS_CREATE
        ),
        new Patch(
            security: SecureRules::PARCOURS_EDIT,
            securityMessage: SecureRules::MSG_PARCOURS_EDIT
        ),
        new Delete(
            security: SecureRules::ADMIN_ONLY,
            securityMessage: SecureRules::MSG_ADMIN_ONLY
        )
    ],
    normalizationContext: [
        "groups" => ["anecdote:read"]
    ]
)]
class Anecdote
{
    #[Groups(["anecdote:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["anecdote:read"])]
    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Contenu $premierContenu = null;

    #[ORM\OneToOne(targetEntity: self::class, cascade: ['persist', 'remove'])]
    private ?self $anecdoteSuivante = null;

    #[ORM\OneToOne(inversedBy: 'anecdote', cascade: ['persist', 'remove'])]
    private ?Quiz $quiz = null;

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

    #[Groups(["anecdote:read"])]
    #[SerializedName("premierContenu")]
    public function getPremierContenuId(): ?int
    {
        return $this->premierContenu?->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    #[Groups(["anecdote:read"])]
    #[SerializedName("anecdoteSuivante")]
    public function getAnecdoteSuivanteId(): ?int
    {
        return $this->anecdoteSuivante?->getId();
    }

    #[Groups(["anecdote:read"])]
    #[SerializedName("quiz")]
    public function getQuizId(): ?int
    {
        return $this->quiz?->getId();
    }
}
