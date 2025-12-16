<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\ParcoursScenariseRepository;
use App\Security\SecureRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: ParcoursScenariseRepository::class)]
#[ApiResource(
    description: "Les parcours scénarisés",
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
    normalizationContext: ["groups" => ["parcours:read"]]
)]
class ParcoursScenarise
{
    #[Groups(["parcours:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["parcours:read"])]
    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[Groups(["parcours:read"])]
    #[ORM\Column(length: 255)]
    private ?string $descriptionCourte = null;

    #[Groups(["parcours:read"])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $descriptionLongue = null;

    #[Groups(["parcours:read"])]
    #[ORM\Column(nullable: true)]
    private ?array $tags = null;

    #[ORM\OneToOne(targetEntity: self::class, cascade: ['persist', 'remove'])]
    private ?self $parcoursSuggere = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etape $premiereEtape = null;

    #[ORM\ManyToOne]
    private ?Image $image = null;

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescriptionCourte(): ?string
    {
        return $this->descriptionCourte;
    }

    public function setDescriptionCourte(string $descriptionCourte): static
    {
        $this->descriptionCourte = $descriptionCourte;

        return $this;
    }

    public function getDescriptionLongue(): ?string
    {
        return $this->descriptionLongue;
    }

    public function setDescriptionLongue(?string $descriptionLongue): static
    {
        $this->descriptionLongue = $descriptionLongue;

        return $this;
    }

    public function getTags(): ?array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): static
    {
        $this->tags = $tags;

        return $this;
    }

    public function getParcoursSuggere(): ?self
    {
        return $this->parcoursSuggere;
    }

    public function setParcoursSuggere(?self $parcoursSuggere): static
    {
        $this->parcoursSuggere = $parcoursSuggere;

        return $this;
    }

    public function getPremiereEtape(): ?Etape
    {
        return $this->premiereEtape;
    }

    public function setPremiereEtape(Etape $premiereEtape): static
    {
        $this->premiereEtape = $premiereEtape;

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

    #[Groups(["parcours:read"])]
    #[SerializedName("premiereEtape")]
    public function getPremiereEtapeId(): ?int
    {
        return $this->premiereEtape?->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}
