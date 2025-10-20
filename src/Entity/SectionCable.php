<?php

namespace App\Entity;

use App\Model\Project\Form\SectionCableForm;
use App\Repository\SectionCableRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: SectionCableRepository::class)]
class SectionCable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'boolean', options: ['default' => 'false'])]
    private bool $hasDeprecatedInfo = false;

    public function __construct(
        #[ORM\Column(type: 'uuid')]
        private Uuid $sectionId,
        #[ORM\Column(type: 'integer')]
        private int $cableId,
        #[ORM\Column(type: 'integer')]
        private int $units
    ) {
    }

    public function clone(Uuid $sectionId): self
    {
        return new self(
            sectionId: $sectionId,
            cableId: $this->cableId,
            units: $this->units
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSectionId(): Uuid
    {
        return $this->sectionId;
    }

    public function getCableId(): int
    {
        return $this->cableId;
    }

    public function getUnits(): int
    {
        return $this->units;
    }

    public function updateFromForm(SectionCableForm $sectionCableForm, bool $hasDeprecatedInfo): self
    {
        $this->cableId = $sectionCableForm->getValidatedCableId();
        $this->units = $sectionCableForm->getValidatedUnits();
        $this->hasDeprecatedInfo = $hasDeprecatedInfo;

        return $this;
    }

    public function hasDeprecatedInfo(): bool
    {
        return $this->hasDeprecatedInfo;
    }

    public function setHasDeprecatedInfo(bool $hasDeprecatedInfo): self
    {
        $this->hasDeprecatedInfo = $hasDeprecatedInfo;

        return $this;
    }
}
