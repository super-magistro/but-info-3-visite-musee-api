<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\Trait\LegacyIdTrait;
use App\Entity\Trait\PublicationAwareTrait;
use App\Repository\OeuvreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OeuvreRepository::class)]
#[ApiResource]
class Oeuvre
{
    use LegacyIdTrait;
    use PublicationAwareTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $date = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $localisation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $auteur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $urlQrCode = null;

    /**
     * @var int|null $positionImmanquable
     * If > -1, then immanquable, else null
     */
    #[ORM\Column(nullable: true)]
    private ?int $positionImmanquable = null;

    #[ORM\Column(nullable: true)]
    private ?array $coordonnees = null;

    /**
     * @var array|null $images
     * Includes whole image related blocs (principale, deBase, localisation)
     */
    #[ORM\Column(nullable: true)]
    private ?array $images = null;

    #[ORM\ManyToOne(targetEntity: Salle::class, inversedBy: 'oeuvres')]
    #[ORM\JoinColumn(nullable: true)]   // Some Oeuvres for Rochefort don't have a salle
    private ?Salle $salle = null;

    /**
     * @var Collection<int, Anecdote>
     */
    #[ORM\OneToMany(targetEntity: Anecdote::class, mappedBy: 'oeuvre')]
    private Collection $anecdotes;

    /**
     * @var Collection<int, Balise>
     */
    #[ORM\ManyToMany(targetEntity: Balise::class, mappedBy: 'oeuvres')]
    private Collection $balises;

    #[ORM\OneToOne(mappedBy: 'oeuvre', cascade: ['persist', 'remove'])]
    private ?Quiz $quiz = null;

    public function __construct()
    {
        $this->anecdotes = new ArrayCollection();
        $this->balises = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function setDate(?string $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function setLocalisation(?string $localisation): static
    {
        $this->localisation = $localisation;

        return $this;
    }

    public function getAuteur(): ?string
    {
        return $this->auteur;
    }

    public function setAuteur(?string $auteur): static
    {
        $this->auteur = $auteur;

        return $this;
    }

    public function getUrlQrCode(): ?string
    {
        return $this->urlQrCode;
    }

    public function setUrlQrCode(?string $urlQrCode): static
    {
        $this->urlQrCode = $urlQrCode;

        return $this;
    }

    public function getPositionImmanquable(): ?int
    {
        return $this->positionImmanquable;
    }

    public function setPositionImmanquable(?int $positionImmanquable): static
    {
        $this->positionImmanquable = $positionImmanquable;

        return $this;
    }

    public function getCoordonnees(): ?array
    {
        return $this->coordonnees;
    }

    public function setCoordonnees(?array $coordonnees): static
    {
        $this->coordonnees = $coordonnees;

        return $this;
    }

    public function getImages(): ?array
    {
        return $this->images;
    }

    public function setImages(?array $images): static
    {
        $this->images = $images;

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

    /**
     * @return Collection<int, Anecdote>
     */
    public function getAnecdotes(): Collection
    {
        return $this->anecdotes;
    }

    public function addAnecdote(Anecdote $anecdote): static
    {
        if (!$this->anecdotes->contains($anecdote)) {
            $this->anecdotes->add($anecdote);
            $anecdote->setOeuvre($this);
        }

        return $this;
    }

    public function removeAnecdote(Anecdote $anecdote): static
    {
        if ($this->anecdotes->removeElement($anecdote)) {
            // set the owning side to null (unless already changed)
            if ($anecdote->getOeuvre() === $this) {
                $anecdote->setOeuvre(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Balise>
     */
    public function getBalises(): Collection
    {
        return $this->balises;
    }

    public function addBalise(Balise $balise): static
    {
        if (!$this->balises->contains($balise)) {
            $this->balises->add($balise);
            $balise->addOeuvre($this);
        }

        return $this;
    }

    public function removeBalise(Balise $balise): static
    {
        if ($this->balises->removeElement($balise)) {
            $balise->removeOeuvre($this);
        }

        return $this;
    }

    public function getQuiz(): ?Quiz
    {
        return $this->quiz;
    }

    public function setQuiz(?Quiz $quiz): static
    {
        // unset the owning side of the relation if necessary
        if ($quiz === null && $this->quiz !== null) {
            $this->quiz->setOeuvre(null);
        }

        // set the owning side of the relation if necessary
        if ($quiz !== null && $quiz->getOeuvre() !== $this) {
            $quiz->setOeuvre($this);
        }

        $this->quiz = $quiz;

        return $this;
    }
}
