<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\NiveauRepository;
use App\Security\VoterRules; // ✅ Import des règles de sécurité
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: NiveauRepository::class)]
#[ApiResource(
    description: "Les niveaux (étages) des salles",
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
        "groups" => ["niveau:read"]
    ]
)]
class Niveau
{
    #[Groups(["niveau:read", "salle:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["niveau:read"])]
    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, Salle>
     */
    #[ORM\OneToMany(targetEntity: Salle::class, mappedBy: 'niveau')]
    private Collection $salles;

    public function __construct()
    {
        $this->salles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    /**
     * @return Collection<int, Salle>
     */
    public function getSalles(): Collection
    {
        return $this->salles;
    }

    public function addSalle(Salle $salle): static
    {
        if (!$this->salles->contains($salle)) {
            $this->salles->add($salle);
            $salle->setNiveau($this);
        }

        return $this;
    }

    public function removeSalle(Salle $salle): static
    {
        if ($this->salles->removeElement($salle)) {
            // set the owning side to null (unless already changed)
            if ($salle->getNiveau() === $this) {
                $salle->setNiveau(null);
            }
        }

        return $this;
    }
}
