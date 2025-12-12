<?php

namespace App\Security;

use App\Repository\ApiTokenRepository;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

class ApiTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(
        private ApiTokenRepository $apiTokenRepository,
    ) {
    }

    public function getUserBadgeFrom(#[\SensitiveParameter] string $accessToken): UserBadge
    {
        // 1. Chercher le token en base de données
        $token = $this->apiTokenRepository->findOneBy(['token' => $accessToken]);

        // 2. Vérifier s'il existe et s'il est valide (date)
        if (null === $token || !$token->isValid()) {
            throw new BadCredentialsException('Invalid credentials.');
        }

        // 3. (Important) Transmettre les scopes du token à l'utilisateur
        // Cela permet de limiter les droits de ce token spécifique
        $token->getOwnedBy()->setAccessTokenScopes($token->getScopes());

        // 4. Retourner le UserBadge qui authentifie l'utilisateur
        return new UserBadge($token->getOwnedBy()->getUserIdentifier());
    }
}
