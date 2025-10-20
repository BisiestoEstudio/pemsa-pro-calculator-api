<?php

namespace App\Model\User;

use App\Enum\Locale;
use LogicException;
use Symfony\Component\Validator\Constraints as Assert;

class UserForm
{
    public function __construct(
        #[Assert\NotBlank]
        public readonly ?Locale $locale
    ) {
    }

    public static function fromJson(array $json): self
    {
        return new self(
            Locale::tryFrom($json['locale'])
        );
    }

    public function getValidatedLocale(): Locale
    {
        if ($this->locale === null) {
            throw new LogicException('locale is null');
        }
        return $this->locale;
    }
}
