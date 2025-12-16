<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\IndiceRepository;
use App\Security\SecureRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: IndiceRepository::class)]
#[ApiResource(
    description: "Les indices des quiz",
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
        "groups" => ["indice:read"]
    ]
)]
class Indice
{
    #[Groups(["indice:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["indice:read"])]
    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Contenu $contenu = null;

    #[ORM\ManyToOne(inversedBy: 'indicesBonus')]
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

    public function getContenu(): ?Contenu
    {
        return $this->contenu;
    }

    public function setContenu(Contenu $contenu): static
    {
        $this->contenu = $contenu;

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

    #[Groups(["indice:read"])]
    #[SerializedName("contenu")]
    public function getContenuId(): ?int
    {
        return $this->contenu?->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}
