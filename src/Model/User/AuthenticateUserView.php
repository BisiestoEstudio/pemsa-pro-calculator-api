<?php

namespace App\Model\User;


class AuthenticateUserView
{
    public function __construct(public readonly string $token, public readonly string $refreshToken)
    {
    }
}
