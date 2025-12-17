<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\Trait\LegacyIdTrait;
use App\Entity\Trait\PublicationAwareTrait;
use App\Repository\BaliseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BaliseRepository::class)]
#[ApiResource]
class Balise
{
    use LegacyIdTrait;
    use PublicationAwareTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $minor = null;

    #[ORM\Column]
    private ?int $major = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $latUser = "0.00";

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $longUser = "0.00";

    #[ORM\ManyToOne]
    private ?Salle $salle = null;

    /**
     * @var Collection<int, Oeuvre>
     */
    #[ORM\ManyToMany(targetEntity: Oeuvre::class, inversedBy: 'balises')]
    private Collection $oeuvres;

    public function __construct()
    {
        $this->oeuvres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMinor(): ?int
    {
        return $this->minor;
    }

    public function setMinor(int $minor): static
    {
        $this->minor = $minor;

        return $this;
    }

    public function getMajor(): ?int
    {
        return $this->major;
    }

    public function setMajor(int $major): static
    {
        $this->major = $major;

        return $this;
    }

    public function getLatUser(): ?string
    {
        return $this->latUser;
    }

    public function setLatUser(?string $latUser): static
    {
        $this->latUser = $latUser;

        return $this;
    }

    public function getLongUser(): ?string
    {
        return $this->longUser;
    }

    public function setLongUser(?string $longUser): static
    {
        $this->longUser = $longUser;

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
     * @return Collection<int, Oeuvre>
     */
    public function getOeuvres(): Collection
    {
        return $this->oeuvres;
    }

    public function addOeuvre(Oeuvre $oeuvre): static
    {
        if (!$this->oeuvres->contains($oeuvre)) {
            $this->oeuvres->add($oeuvre);
        }

        return $this;
    }

    public function removeOeuvre(Oeuvre $oeuvre): static
    {
        $this->oeuvres->removeElement($oeuvre);

        return $this;
    }
}
