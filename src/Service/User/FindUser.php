<?php

namespace App\Service\User;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindUser
{

    public function __construct(private UserRepository $userRepository)
    {
    }

    public function __invoke(int|string $id): User
    {
        $user = $this->userRepository->find($id);
        if ($user === null) {
            throw new NotFoundHttpException("User with id \"$id\" not found");
        }
        return $user;
    }
}
