<?php

namespace App\Service\User;

use App\Model\User\{AuthenticateUserView, UserView};
use App\Repository\UserRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AuthenticateUser
{

    public function __construct(
        private FindUser $findUser,
        private CreateUser $createUser,
        private GenerateAuthTokens $generateAuthTokens,
        private UserRepository $userRepository
    ) {
    }

    public function __invoke(int $wordpressId, string $name): AuthenticateUserView
    {
        $user = null;
        try {
            $user = ($this->findUser)($wordpressId);
            $user->setName($name);
            $this->userRepository->save($user);
        } catch (NotFoundHttpException) {
            $user = ($this->createUser)($wordpressId, $name);
        }
        $tokens = ($this->generateAuthTokens)($user);

        return new AuthenticateUserView($tokens->token, $tokens->refreshToken);
    }
}
