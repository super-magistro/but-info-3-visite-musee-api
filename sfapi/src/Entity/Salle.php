<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\SalleRepository;
use App\Security\VoterRules;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: SalleRepository::class)]
#[ApiResource(
    description: "Les salles des étapes des parcours",
    operations: [
        new Get(
            security: VoterRules::USER_READ,
            securityMessage: VoterRules::MSG_USER_READ
        ),
        new GetCollection(
            security: VoterRules::USER_READ,
            securityMessage: VoterRules::MSG_USER_READ
        ),
        new Post(
            security: VoterRules::PARCOURS_CREATE,
            securityMessage: VoterRules::MSG_PARCOURS_CREATE
        ),
        new Patch(
            security: VoterRules::PARCOURS_EDIT,
            securityMessage: VoterRules::MSG_PARCOURS_EDIT
        ),
        new Delete(
            security: VoterRules::ADMIN_ONLY,
            securityMessage: VoterRules::MSG_ADMIN_ONLY
        )
    ],
    normalizationContext: [
        "groups" => ["salle:read"]
    ]
)]
class Salle
{
    #[Groups(["salle:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["salle:read"])]
    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[Groups(["salle:read"])]
    #[ORM\ManyToOne(inversedBy: 'salles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Niveau $niveau = null;

    /**
     * @var Collection<int, Etape>
     */
    #[ORM\OneToMany(targetEntity: Etape::class, mappedBy: 'salle')]
    private Collection $etapes;

    public function __construct()
    {
        $this->etapes = new ArrayCollection();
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

    public function getNiveau(): ?Niveau
    {
        return $this->niveau;
    }

    public function setNiveau(?Niveau $niveau): static
    {
        $this->niveau = $niveau;

        return $this;
    }

    /**
     * @return Collection<int, Etape>
     */
    public function getEtapes(): Collection
    {
        return $this->etapes;
    }

    public function addEtape(Etape $etape): static
    {
        if (!$this->etapes->contains($etape)) {
            $this->etapes->add($etape);
            $etape->setSalle($this);
        }

        return $this;
    }

    public function removeEtape(Etape $etape): static
    {
        if ($this->etapes->removeElement($etape)) {
            // set the owning side to null (unless already changed)
            if ($etape->getSalle() === $this) {
                $etape->setSalle(null);
            }
        }

        return $this;
    }

    #[Groups(["salle:read"])]
    #[SerializedName("niveau")] // Permet d'avoir la clé "niveau" au lieu de "niveauId"
    public function getNiveauId(): ?int
    {
        // Le ?-> permet d'éviter un crash si niveau est null
        return $this->niveau?->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}
