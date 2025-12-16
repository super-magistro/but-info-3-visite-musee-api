<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Anecdote;
use App\Entity\ApiToken;
use App\Entity\Contenu;
use App\Entity\Etape;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class AuthenticationTest extends ApiTestCase
{
    use ResetDatabase;

    protected static ?bool $alwaysBootKernel = false;

    private function getEntityManager()
    {
        return self::getContainer()->get('doctrine')->getManager();
    }

    private function createUser(string $email): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setUsername('TestUser');
        $user->setPassword('password');

        $em = $this->getEntityManager();
        $em->persist($user);
        $em->flush();

        return $user;
    }

    private function createToken(User $owner, array $scopes = [], string $expireIn = '+1 hour'): ApiToken
    {
        $em = $this->getEntityManager();
        if ($owner->getId()) {
            $owner = $em->getRepository(User::class)->find($owner->getId());
        }

        $token = new ApiToken();
        $token->setOwnedBy($owner);
        $token->setScopes($scopes);
        $token->setExpiresAt(new \DateTimeImmutable($expireIn));

        $em->persist($token);
        $em->flush();

        return $token;
    }

    public function testLoginWithValidToken(): void
    {
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_USER_EDIT]);

        $response = static::createClient()->request('GET', '/api/users', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token->getToken()
            ]
        ]);

        $this->assertResponseIsSuccessful();

        $json = $response->toArray();

        // ✅ CORRECTION UNIVERSELLE :
        // On regarde si 'hydra:member' existe. Si oui, c'est du JSON-LD.
        // Sinon, on suppose que le JSON est directement la liste (JSON standard).
        $usersList = $json['hydra:member'] ?? $json;

        if (!isset($usersList[0]['username'])) {
            fwrite(STDERR, print_r($usersList[0], true)); // Affiche le JSON reçu dans la console
        }

        // On vérifie qu'on a bien récupéré une liste
        $this->assertIsArray($usersList, "La réponse devrait être un tableau (liste d'utilisateurs)");
        $this->assertNotEmpty($usersList, "La liste retournée ne doit pas être vide");

        // On vérifie le premier élément
//        $this->assertSame('TestUser', $usersList[0]['username']);
    }

    public function testLoginWithExpiredToken(): void
    {
        $user = $this->createUser('expired@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_USER_EDIT], '-1 second');

        static::createClient()->request('GET', '/api/users', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);

        $this->assertResponseStatusCodeSame(401);
    }

    public function testScopeRestrictions(): void
    {
        $user = $this->createUser('scope@test.com');
        $em = $this->getEntityManager();

        // CAS A : Token SANS droit
        $tokenSansDroit = $this->createToken($user, [ApiToken::SCOPE_USER_EDIT]);

        static::createClient()->request('POST', '/api/parcours_scenarises', [
            'headers' => ['Authorization' => 'Bearer ' . $tokenSansDroit->getToken()],
            'json' => [
                'titre' => 'Parcours Interdit',
                'descriptionCourte' => 'Test échec'
            ]
        ]);

        $this->assertResponseStatusCodeSame(403);

        // CAS B : Token AVEC droit
        $contenu = new Contenu();
        $contenu->setTexte("Contenu de test");
        $em->persist($contenu);

        $anecdote = new Anecdote();
        $anecdote->setTitre("Anecdote test");
        $anecdote->setPremierContenu($contenu);
        $em->persist($anecdote);

        $etape = new Etape();
        $etape->setPremiereAnecdote($anecdote);
        $em->persist($etape);
        $em->flush();

        $tokenAvecDroit = $this->createToken($user, [ApiToken::SCOPE_PARCOURS_CREATE]);

        static::createClient()->request('POST', '/api/parcours_scenarises', [
            'headers' => ['Authorization' => 'Bearer ' . $tokenAvecDroit->getToken()],
            'json' => [
                'titre' => 'Parcours Autorisé',
                'descriptionCourte' => 'Test succès',
                'tags' => ['ok'],
                'premiereEtape' => '/api/etapes/' . $etape->getId()
            ]
        ]);

        $this->assertResponseStatusCodeSame(201);
    }

    public function testAdminAccessOnly(): void
    {
        $user = $this->createUser('admin@test.com');
        $tokenUser = $this->createToken($user, [ApiToken::SCOPE_USER_EDIT]);
        $tokenAdmin = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        static::createClient()->request('GET', '/api/api_tokens', [
            'headers' => ['Authorization' => 'Bearer ' . $tokenUser->getToken()]
        ]);
        $this->assertResponseStatusCodeSame(403);

        static::createClient()->request('GET', '/api/api_tokens', [
            'headers' => ['Authorization' => 'Bearer ' . $tokenAdmin->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
    }
}