<?php

namespace App\Model\User;

use App\Enum\Locale;

class UserView
{
    public function __construct(public readonly string $name, public readonly Locale $locale)
    {
    }
}
