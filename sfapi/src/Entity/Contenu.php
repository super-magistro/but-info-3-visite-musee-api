<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\ContenuRepository;
use App\Security\SecureRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: ContenuRepository::class)]
#[ApiResource(
    description: "Les contenus (texte, image, etc.)",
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
        "groups" => ["contenu:read"]
    ]
)]
class Contenu
{
    #[Groups(["contenu:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["contenu:read"])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $texte = null;

    #[ORM\ManyToOne(inversedBy: 'contenus')]
    private ?Image $image = null;

    #[ORM\OneToOne(targetEntity: self::class, cascade: ['persist', 'remove'])]
    private ?self $contenuSuivant = null;

    public function getTexte(): ?string
    {
        return $this->texte;
    }

    public function setTexte(?string $texte): static
    {
        $this->texte = $texte;

        return $this;
    }

    public function getImage(): ?Image
    {
        return $this->image;
    }

    public function setImage(?Image $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getContenuSuivant(): ?self
    {
        return $this->contenuSuivant;
    }

    public function setContenuSuivant(?self $contenuSuivant): static
    {
        $this->contenuSuivant = $contenuSuivant;

        return $this;
    }

    #[Groups(["contenu:read"])]
    #[SerializedName("image")]
    public function getImageId(): ?int
    {
        return $this->image?->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    #[Groups(["contenu:read"])]
    #[SerializedName("contenuSuivant")]
    public function getContenuSuivantId(): ?int
    {
        return $this->contenuSuivant?->getId();
    }
}
