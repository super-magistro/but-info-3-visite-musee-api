<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\ReponseRepository;
use App\Security\VoterRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ReponseRepository::class)]
#[ApiResource(
    description: "Les réponses à un quiz",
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
            securityMessage: VoterRules::MSG_ADMIN_ONLY // ✅ Message d'erreur
        )
    ],
    normalizationContext: [
        "groups" => ["reponse:read"]
    ]
)]
class Reponse
{
    #[Groups(["reponse:read"])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(["reponse:read"])]
    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[Groups(["reponse:read"])]
    #[ORM\Column]
    private ?bool $bonneReponse = null;

    #[ORM\ManyToOne(inversedBy: 'reponses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Quiz $quiz = null;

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

    public function isBonneReponse(): ?bool
    {
        return $this->bonneReponse;
    }

    public function setBonneReponse(bool $bonneReponse): static
    {
        $this->bonneReponse = $bonneReponse;

        return $this;
    }

    public function getQuiz(): ?Quiz
    {
        return $this->quiz;
    }

    public function setQuiz(?Quiz $quiz): static
    {
        $this->quiz = $quiz;

        return $this;
    }
}
