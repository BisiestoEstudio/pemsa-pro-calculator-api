<?php

namespace App\Service\User;

use App\Model\User\UserForm;
use App\Model\User\UserView;
use App\Repository\UserRepository;

class PatchUser
{

    public function __construct(private UserRepository $userRepository, private FindUser $findUser)
    {
    }

    public function __invoke(int $userId, UserForm $userForm): UserView
    {
        $user = ($this->findUser)($userId);
        $user->patch($userForm->getValidatedLocale());
        $this->userRepository->save($user);
        return new UserView($user->getName(), $user->getLocale());
    }
}
