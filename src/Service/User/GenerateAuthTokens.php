<?php

namespace App\Service\User;

use App\Entity\User;
use App\Model\Shared\AuthTokens;
use Exception;
use Gesdinet\JWTRefreshTokenBundle\Generator\RefreshTokenGeneratorInterface;
use Gesdinet\JWTRefreshTokenBundle\Model\RefreshTokenManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class GenerateAuthTokens
{
    public function __construct(
        private JWTTokenManagerInterface $jwtTokenManager,
        private RefreshTokenGeneratorInterface $refreshTokenGenerator,
        private RefreshTokenManagerInterface $refreshTokenManager,
        #[Autowire('%app.refresh_token.ttl%')]
        private int $refreshTokenTtl
    ) {
    }

    public function __invoke(User $user): AuthTokens
    {
        $jwt = $this->jwtTokenManager->create($user);
        $refreshToken = $this->refreshTokenGenerator->createForUserWithTtl($user, $this->refreshTokenTtl);
        $refreshTokenAsString = $refreshToken->getRefreshToken();
        if ($refreshTokenAsString === null) {
            throw new Exception('Cannot generate refresh token');
        }
        $this->refreshTokenManager->save($refreshToken);
        return new AuthTokens($jwt, $refreshTokenAsString);
    }
}
