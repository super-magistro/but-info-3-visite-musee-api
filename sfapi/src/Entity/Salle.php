<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\SalleRepository;
use App\Security\SecureRules;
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
        if ($this->etapes->removeElement($etape) and $etape->getSalle() === $this) {
            // set the owning side to null (unless already changed)
            $etape->setSalle(null);
        }

        return $this;
    }

    #[Groups(["salle:read"])]
    #[SerializedName("niveau")] // Permit to get the key 'niveau' instead of 'niveauId'
    public function getNiveauId(): ?int
    {
        // The ?-> permit to avoid a crash if niveau is null
        return $this->niveau?->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}
