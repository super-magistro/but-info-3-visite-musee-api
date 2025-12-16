<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\EtapeRepository;
use App\Security\SecureRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: EtapeRepository::class)]
#[ApiResource(
    description: "Les étapes d'un parcours",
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
        //  We consider creating an etape to be editing an existing parcours
            security: SecureRules::PARCOURS_EDIT,
            securityMessage: SecureRules::MSG_PARCOURS_EDIT
        ),
        new Patch(
            security: SecureRules::PARCOURS_EDIT,
            securityMessage: SecureRules::MSG_PARCOURS_EDIT
        ),
        new Delete(
            security: SecureRules::PARCOURS_EDIT,
            securityMessage: SecureRules::MSG_PARCOURS_EDIT
        )
    ],
    normalizationContext: ["groups" => ["etape:read"]]
)]
class Etape
{
    #[Groups(["etape:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["etape:read"])]
    #[ORM\Column(nullable: true)]
    private ?int $oeuvreId = null;

    #[ORM\ManyToOne(inversedBy: 'etapes')]
    private ?Salle $salle = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Anecdote $premiereAnecdote = null;

    #[ORM\OneToOne(targetEntity: self::class, cascade: ['persist', 'remove'])]
    private ?self $etapeSuivante = null;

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

    #[Groups(["etape:read"])]
    #[SerializedName("premiereAnecdote")]
    public function getPremiereAnecdoteId(): ?int
    {
        return $this->premiereAnecdote?->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    #[Groups(["etape:read"])]
    #[SerializedName("etapeSuivante")]
    public function getEtapeSuivanteId(): ?int
    {
        return $this->etapeSuivante?->getId();
    }

    #[Groups(["etape:read"])]
    #[SerializedName("salle")]
    public function getSalleeId(): ?int
    {
        return $this->salle?->getId();
    }
}
