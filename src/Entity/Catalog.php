<?php

namespace App\Entity;

use App\Enum\Locale;
use App\Repository\CatalogRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CatalogRepository::class)]
class Catalog
{
    /**
     * @param TranslatedField<string> $name
     * @param TranslatedField<string> $link
     */
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: 'integer')]
        private int $id,
        #[ORM\Embedded(TranslatedField::class, columnPrefix: 'name_')]
        private TranslatedField $name,
        #[ORM\Column(type: 'string', length: 255)]
        private string $reference,
        #[ORM\Embedded(TranslatedField::class, columnPrefix: 'link_')]
        private TranslatedField $link,
        #[ORM\Column(type: 'integer')]
        private int $updatedFromPimAt
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    /**
     * @return TranslatedField<string>
     */
    public function getName(): TranslatedField
    {
        return $this->name;
    }

    /**
     * @return TranslatedField<string>
     */
    public function getLink(): TranslatedField
    {
        return $this->link;
    }

    public function getUpdatedFromPimAt(): int
    {
        return $this->updatedFromPimAt;
    }

    public function setUpdatedFromPimAt(int $updatedFromPimAt): self
    {
        $this->updatedFromPimAt = $updatedFromPimAt;
        return $this;
    }

    /**
     * @param TranslatedField<string> $name
     * @param TranslatedField<string> $link
     */
    public function update(
        int $id,
        string $reference,
        TranslatedField $name,
        TranslatedField $link,
        int $updatedFromPimAt
    ): self {
        $this->id = $id;
        $this->reference = $reference;
        $this->name = $name;
        $this->link = $link;
        $this->updatedFromPimAt = $updatedFromPimAt;
        return $this;
    }

    public function isVideo(): bool
    {
        $inSpanish = strpos($this->link->getTranslation(Locale::SPANISH), 'youtube') !== false;
        $inEnglish = strpos($this->link->getTranslation(Locale::ENGLISH), 'youtube') !== false;

        return $inSpanish || $inEnglish;
    }
}
