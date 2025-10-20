<?php

namespace App\Model\Shared;

class AuthTokens
{
    public function __construct(public readonly string $token, public readonly string $refreshToken)
    {
    }

    public function toArray(): array
    {
        return [
            'token' => $this->token,
            'refreshToken' => $this->refreshToken
        ];
    }
}
