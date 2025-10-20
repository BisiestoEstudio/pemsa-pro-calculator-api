<?php

namespace App\Entity;

use App\Enum\Locale;
use Doctrine\ORM\Mapping as ORM;

/**
 * @phpstan-template T of string|array
 */
#[ORM\Embeddable]
class TranslatedField
{
    /**
     * @phpstan-param array{'es': T, "en": T, "pt": T, "fr": T}  $translations
     */
    private function __construct(
        #[ORM\Column(type: 'json')]
        private array $translations
    ) {
    }

    /**
     * @template S of string|array
     * @phpstan-param S $es
     * @phpstan-param S $en
     * @phpstan-param S $fr
     * @phpstan-param S $pt
     * @phpstan-return self<S>
     */
    public static function create(
        $es,
        $en,
        $fr,
        $pt,
    ): self {
        return new self([
            Locale::SPANISH->value => $es,
            Locale::ENGLISH->value => $en,
            Locale::FRENCH->value => $fr,
            Locale::PORTUGUESE->value => $pt,
        ]);
    }

    public function getTranslations(): array
    {
        return $this->translations;
    }

    /**
     * @param Locale $locale
     * @phpstan-return T|null
     */
    public function getTranslation(Locale $locale): string|array|null
    {
        return $this->translations[$locale->value] ?? null;
    }
}
