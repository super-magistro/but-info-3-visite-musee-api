<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Repository\ApiTokenRepository;
use App\Security\SecureRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ApiTokenRepository::class)]
#[ApiResource(
    description: "Gestion des tokens API (Accès Admin uniquement)",
    operations: [
        new Get(
            security: SecureRules::ADMIN_ONLY,
            securityMessage: SecureRules::MSG_ADMIN_ONLY
        ),
        new GetCollection(
            security: SecureRules::ADMIN_ONLY,
            securityMessage: SecureRules::MSG_ADMIN_ONLY
        ),
        new Post(
            security: SecureRules::ADMIN_ONLY,
            securityMessage: SecureRules::MSG_ADMIN_ONLY
        ),
        new Delete(
            security: SecureRules::ADMIN_ONLY,
            securityMessage: SecureRules::MSG_ADMIN_ONLY
        )
    ],
    normalizationContext: [
        "groups" => ["api_token:read"]
    ]
)]
class ApiToken
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["api_token:read"])]
    private ?int $id = null;

    #[ORM\Column(length: 68)]
    #[Groups(["api_token:read"])] // Attention : here the token is visible. We need to make it private if needed.
    private ?string $token = null;

    #[ORM\Column]
    #[Groups(["api_token:read"])]
    private array $scopes = [];

    #[ORM\Column(nullable: true)]
    #[Groups(["api_token:read"])]
    private ?\DateTimeImmutable $expiresAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(["api_token:read"])]
    private ?User $ownedBy = null;

    // const for the scopes
    public const SCOPE_USER_EDIT = 'ROLE_USER_EDIT';
    public const SCOPE_PARCOURS_CREATE = 'ROLE_PARCOURS_CREATE';
    public const SCOPE_PARCOURS_EDIT = 'ROLE_PARCOURS_EDIT';
    public const SCOPE_ADMIN = 'ROLE_ADMIN';

    public function __construct(string $tokenType = 'TCP_')
    {
        // Generation of unique token
        $this->token = $tokenType.bin2hex(random_bytes(32));
        $this->expiresAt = new \DateTimeImmutable('+1 year');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(string $token): static
    {
        $this->token = $token;

        return $this;
    }

    public function getScopes(): array
    {
        return $this->scopes;
    }

    public function setScopes(array $scopes): static
    {
        $this->scopes = $scopes;

        return $this;
    }

    public function getExpiresAt(): ?\DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(?\DateTimeImmutable $expiresAt): static
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }

    public function isValid(): bool {
        return $this->expiresAt === null || $this->expiresAt > new \DateTimeImmutable();
    }

    public function getOwnedBy(): ?User
    {
        return $this->ownedBy;
    }

    public function setOwnedBy(?User $ownedBy): static
    {
        $this->ownedBy = $ownedBy;
        return $this;
    }
}
