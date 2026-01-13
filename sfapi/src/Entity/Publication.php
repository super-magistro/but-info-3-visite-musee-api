<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\Controller\ExportController;
use App\Controller\ImportController;
use App\Entity\Trait\LegacyIdTrait;
use App\Repository\PublicationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PublicationRepository::class)]
#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Get(
            uriTemplate: '/export/legacy',
            controller: ExportController::class,
            description: "Generates legacy JSON for existing app features for a given museum slug.",
            read: false, // does not read a specific doctrine entity
            name: 'export_legacy_json',
            parameters: [
                new QueryParameter(
                    key: 'slug',
                    schema: ['type' => 'string'],
                    description: 'Unique slug identifier',
                    required: true
                )
            ]
        ),
        new Post(
            uriTemplate: '/api/publications',
            shortName: "Create a publication or copy another and change the parcours",
            name: 'api_import',
            parameters: [
                new QueryParameter(
                    key: 'slug',
                    schema: ['type' => 'string'],
                    description: 'Unique slug identifier for the NEW publication',
                    required: true
                ),
                new QueryParameter(
                    key: 'legacyId',
                    schema: ['type' => 'integer'],
                    description: 'If set, copies content from this ID (excluding parcours) instead of using body',
                    required: false
                )
            ],
        )
    ]
)]
#[ORM\UniqueConstraint(name: 'uniq_decoupe_legacy_pub', columns: ['legacy_id', 'id'])]
class Publication
{
    use LegacyIdTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $version = null;

    #[ORM\Column(length: 50)]
    private ?string $intitule = null;

    #[ORM\Column(length: 255)]
    private ?string $createur = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateCreation = null;

    /**
     * @var array $metadonnees
     * Includes whole "metadonnees" bloc (nomMusee, logo, couleurs...)
     */
    #[ORM\Column]
    private array $metadonnees = [];

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $parcoursMoment = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(string $version): static
    {
        $this->version = $version;

        return $this;
    }

    public function getIntitule(): ?string
    {
        return $this->intitule;
    }

    public function setIntitule(string $intitule): static
    {
        $this->intitule = $intitule;

        return $this;
    }

    public function getCreateur(): ?string
    {
        return $this->createur;
    }

    public function setCreateur(string $createur): static
    {
        $this->createur = $createur;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeImmutable
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeImmutable $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function getMetadonnees(): array
    {
        return $this->metadonnees;
    }

    public function setMetadonnees(array $metadonnees): static
    {
        $this->metadonnees = $metadonnees;

        return $this;
    }

    public function getParcoursMoment(): ?string
    {
        return $this->parcoursMoment;
    }

    public function setParcoursMoment(?string $parcoursMoment): static
    {
        $this->parcoursMoment = $parcoursMoment;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }
}
