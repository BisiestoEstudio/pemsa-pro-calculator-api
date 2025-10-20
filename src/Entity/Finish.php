<?php

namespace App\Entity;

use App\Repository\FinishRepository;
use Doctrine\ORM\Mapping as ORM;
use LogicException;

#[ORM\Entity(repositoryClass: FinishRepository::class)]
class Finish
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /**
     * @param TranslatedField<string> $name
     */
    public function __construct(
        #[ORM\Column(type: 'string', length: 256, nullable: false)]
        private string $reference,
        #[ORM\Embedded(TranslatedField::class, columnPrefix: 'name_')]
        private TranslatedField $name,
        #[ORM\Column(type: 'integer')]
        private int $updatedFromPimAt
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSafeId(): int
    {
        if ($this->id === null) {
            throw new LogicException('id is null');
        }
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
     * @param TranslatedField<string> $name
     */
    public function setName(TranslatedField $name): self
    {
        $this->name = $name;
        return $this;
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
     */
    public function update(TranslatedField $name, int $updatedFromPimAt): self
    {
        $this->updatedFromPimAt = $updatedFromPimAt;
        $this->name = $name;
        return $this;
    }
}
