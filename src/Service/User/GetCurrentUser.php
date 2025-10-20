<?php

namespace App\Service\User;

use App\Entity\User;
use LogicException;
use Symfony\Component\Security\Core\Security as SymfonySecurity;

class GetCurrentUser
{

    public function __construct(private SymfonySecurity $security)
    {
    }

    public function getUser(): ?User
    {
        $user = $this->security->getUser();
        if ($user !== null && !$user instanceof User) {
            throw new LogicException(
                sprintf('Pemsa only has users of class %s', User::class)
            );
        }
        return $user;
    }

    public function getSafeUser(): User
    {
        $user = $this->getUser();
        if ($user === null) {
            throw new LogicException(
                sprintf('Avoid calling this method without being sure that an user is logged in')
            );
        }
        return $user;
    }
}
