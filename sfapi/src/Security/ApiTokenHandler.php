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

    /**
     * Authentifie un utilisateur à partir d'un token d'accès.
     *
     * Cette méthode est appelée automatiquement par le firewall 'main' (via access_token)
     * à chaque requête contenant un header "Authorization: Bearer ...".
     *
     * Workflow :
     * 1. Recherche du token exact en base de données.
     * 2. Vérification de la validité (token non trouvé ou expiré = rejet).
     * 3. Injection dynamique des scopes (rôles) du token dans l'entité User.
     * 4. Création du UserBadge permettant à Symfony de charger l'utilisateur.
     *
     * @param string $accessToken Le jeton brut extrait de la requête.
     * L'attribut #[\SensitiveParameter] empêche ce token d'apparaître
     * dans les logs d'erreurs (stack trace) en cas de crash.
     *
     * @return UserBadge L'objet contenant l'identifiant unique (email) de l'utilisateur.
     *
     * @throws BadCredentialsException Si le token n'existe pas ou n'est plus valide (401 Unauthorized).
     */
    public function getUserBadgeFrom(#[\SensitiveParameter] string $accessToken): UserBadge
    {
        $token = $this->apiTokenRepository->findOneBy(['token' => $accessToken]);

        if (null === $token || !$token->isValid()) {
            throw new BadCredentialsException('Invalid credentials.');
        }

        $token->getOwnedBy()->setAccessTokenScopes($token->getScopes());

        return new UserBadge($token->getOwnedBy()->getUserIdentifier());
    }
}
