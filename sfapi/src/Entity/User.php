<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Repository\UserRepository;
use App\Security\VoterRules;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
// ✅ Import vital pour éviter l'erreur "LoaderLoadException"
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

// Configuration API Platform
#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Post(
            security: VoterRules::PUBLIC_ACCESS,
            validationContext: ['groups' => ['Default', 'user:create']]
        ),
        new Put(
            security: VoterRules::USER_EDIT,
            securityMessage: VoterRules::MSG_USER_EDIT
        ),
        new Patch(
            security: VoterRules::USER_EDIT,
            securityMessage: VoterRules::MSG_USER_EDIT
        ),
        new Delete(
            security: VoterRules::ADMIN_ONLY,
            securityMessage: VoterRules::MSG_ADMIN_ONLY
        )
    ],
    normalizationContext: ['groups' => ['user:read']],
    denormalizationContext: ['groups' => ['user:write']],
    security: VoterRules::USER_READ,
)]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    #[Assert\Email]
    // ✅ CORRECTION : Une seule ligne Groups ici (fusion des droits lecture/écriture)
    #[Groups(['user:read', 'user:write', 'user:create'])]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    #[Groups(['user:read'])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    #[Groups(['user:write', 'user:create'])] // Pas de lecture par sécurité
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    #[Groups(['user:read', 'user:write', 'user:create'])] // ✅ Indispensable pour le test
    private ?string $username = null;

    // Propriété non stockée en BDD pour gérer les tokens
    private ?array $accessTokenScopes = null;

    public function __construct()
    {
        // On force le rôle par défaut dès la création de l'objet
        $this->roles = ['ROLE_USER'];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        // Si on est connecté via un Token API, on privilégie les scopes du token
        if (null !== $this->accessTokenScopes) {
            // On ajoute ROLE_USER pour garantir le minimum syndical
            return array_unique(array_merge(['ROLE_USER'], $this->accessTokenScopes));
        }

        // Sinon comportement standard
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function setAccessTokenScopes(?array $scopes): void {
        $this->accessTokenScopes = $scopes;
    }
}
