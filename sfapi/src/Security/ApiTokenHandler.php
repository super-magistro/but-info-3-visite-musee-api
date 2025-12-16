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

     * Authenticates a user using an access token.
     *
     * This method is automatically called by the 'main' firewall (via access_token)
     * on every request containing an "Authorization: Bearer..." header.
     * Workflow:
     * 1. Retrieves the exact token from the database.
     * 2. Checks its validity (token not found or expired = rejection).
     * 3. Dynamically injects the token's scopes (roles) into the User entity.
     * 4. Creates the UserBadge, allowing Symfony to load the user.
     * @param string $accessToken The raw token extracted from the request.
     * The #[\SensitiveParameter] attribute prevents this token from appearing
     * in error logs (stack trace) in case of a crash.
     * @return UserBadge The object containing the user's unique identifier (email).
     *
     * @throws BadCredentialsException if the token does not exist or is no longer valid (401 Unauthorized).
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
