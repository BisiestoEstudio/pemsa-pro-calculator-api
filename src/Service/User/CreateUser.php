<?php

namespace App\Service\User;

use App\Entity\User;
use App\Repository\UserRepository;

class CreateUser
{

    public function __construct(private UserRepository $userRepository)
    {
    }

    public function __invoke(int $wordpressId, string $email): User
    {
        $user = new User($wordpressId, $email);
        $this->userRepository->save($user);
        return $user;
    }
}
