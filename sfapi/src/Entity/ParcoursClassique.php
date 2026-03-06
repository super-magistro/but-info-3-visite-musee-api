<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\Trait\LegacyIdTrait;
use App\Entity\Trait\PublicationAwareTrait;
use App\Repository\ParcoursRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParcoursRepository::class)]
#[ApiResource]
class ParcoursClassique
{
    use LegacyIdTrait;
    use PublicationAwareTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private ?string $descriptionCourte = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $duree = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $parcoursSuggere = null;

    #[ORM\Column]
    private array $imagePrincipale = [];

    #[ORM\Column(type: 'json', options: ['default' => '[]'])]
    private array $tags = [];

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $questions = null;

    /**
     * @var Collection<int, ParcoursClassiqueEtape>
     */
    #[ORM\OneToMany(targetEntity: ParcoursClassiqueEtape::class, mappedBy: 'parcours', cascade: ['persist', 'remove'])]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $etapes;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cadrePhoto = null;

    #[ORM\Column(nullable: true)]
    private ?float $notation = null;

    #[ORM\Column]
    private ?int $nbNotation = 0;

    #[ORM\Column(nullable: true)]
    private ?int $temps = null;

    #[ORM\Column]
    private ?int $nbChrono = 0;

    public function __construct()
    {
        $this->etapes = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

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

    public function getDuree(): ?string
    {
        return $this->duree;
    }

    public function setDuree(?string $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getParcoursSuggere(): ?string
    {
        return $this->parcoursSuggere;
    }

    public function setParcoursSuggere(?string $parcoursSuggere): static
    {
        $this->parcoursSuggere = $parcoursSuggere;

        return $this;
    }

    public function getImagePrincipale(): array
    {
        return $this->imagePrincipale;
    }

    public function setImagePrincipale(array $imagePrincipale): static
    {
        $this->imagePrincipale = $imagePrincipale;

        return $this;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): static
    {
        $this->tags = $tags;

        return $this;
    }

    public function getQuestions(): ?array
    {
        return $this->questions;
    }

    public function setQuestions(?array $questions): static
    {
        $this->questions = $questions;

        return $this;
    }

    /**
     * @return Collection<int, ParcoursClassiqueEtape>
     */
    public function getEtapes(): Collection
    {
        return $this->etapes;
    }

    public function addEtape(ParcoursClassiqueEtape $etape): static
    {
        if (!$this->etapes->contains($etape)) {
            $this->etapes->add($etape);
            $etape->setParcours($this);
        }

        return $this;
    }

    public function removeEtape(ParcoursClassiqueEtape $etape): static
    {
        if ($this->etapes->removeElement($etape)) {
            // set the owning side to null (unless already changed)
            if ($etape->getParcours() === $this) {
                $etape->setParcours(null);
            }
        }

        return $this;
    }

    public function getCadrePhoto(): ?string
    {
        return $this->cadrePhoto;
    }

    public function setCadrePhoto(?string $cadrePhoto): static
    {
        $this->cadrePhoto = $cadrePhoto;

        return $this;
    }

    public function getNotation(): ?float
    {
        return $this->notation;
    }

    public function setNotation(?float $notation): static
    {
        if($this->notation == null) {
            $this->notation = $notation;
        } else {
            $this->notation = ($this->notation * $this->nbNotation + $notation) / $this->nbNotation + 1;
        }
        $this->setNbNotation($this->nbNotation + 1);

        return $this;
    }

    public function getNbNotation(): ?int
    {
        return $this->nbNotation;
    }

    public function setNbNotation(int $nbNotation): static
    {
        $this->nbNotation = $nbNotation;

        return $this;
    }

    public function getTemps(): ?int
    {
        return $this->temps;
    }

    public function setTemps(?int $temps): static
    {
        if($this->temps == null) {
            $this->temps = $temps;
        } else {
            $this->temps = ($this->temps * $this->nbChrono + $temps) / $this->nbChrono + 1;
        }
        $this->setNbChrono($this->nbChrono + 1);

        return $this;
    }

    public function getNbChrono(): ?int
    {
        return $this->nbChrono;
    }

    public function setNbChrono(int $nbChrono): static
    {
        $this->nbChrono = $nbChrono;

        return $this;
    }
}
