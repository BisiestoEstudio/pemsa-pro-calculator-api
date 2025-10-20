<?php

namespace App\Model\Project\Form;

use App\Enum\CablesPlacement;
use App\Enum\ExtensionType;
use Exception;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

class SectionForm
{
    /**
     * @param SectionCableForm[] $sectionCableForms
     */
    public function __construct(
        #[Assert\NotBlank]
        public readonly ?Uuid $id,
        public readonly ?string $name,
        public readonly ?string $notes,
        #[Assert\NotBlank]
        public readonly ?int $traySystemId,
        public readonly ?int $finishId,
        #[Assert\NotBlank]
        public readonly ?float $length,
        #[Assert\NotBlank]
        #[Assert\Range(
            min: 1,
            max: 2
        )]
        public readonly ?float $distance,
        #[Assert\NotBlank]
        public readonly ?CablesPlacement $cablesPlacement,
        #[Assert\NotBlank]
        public readonly ?ExtensionType $extensionType,
        #[Assert\NotBlank]
        #[Assert\Range(
            min: 0,
            max: 100
        )]
        public readonly ?float $extension,
        public readonly ?int $trayId,
        public readonly array $sectionCableForms,
        public readonly int $position
    ) {
    }


    /**
     * @param SectionCableForm[] $sectionCableForms
     */
    public static function fromJson(array $json, array $sectionCableForms): self
    {
        return new self(
            $json['id'] === null ? null : Uuid::fromString($json['id']),
            $json['name'] ?? null,
            $json['notes'] ?? null,
            $json['traySystemId'] ?? null,
            $json['finishId'] ?? null,
            $json['length'] ?? null,
            $json['distance'] ?? null,
            CablesPlacement::tryFrom($json['cablesPlacement']) ?? null,
            ExtensionType::tryFrom($json['extensionType']) ?? null,
            $json['extension'] ?? null,
            $json['tray']['id'] ?? null,
            $sectionCableForms,
            $json['position']
        );
    }

    public function getValidatedTraySystemId(): int
    {
        if ($this->traySystemId === null) {
            throw new Exception('Tray system id is null');
        }
        return $this->traySystemId;
    }

    public function getValidatedLength(): float
    {
        if ($this->length === null) {
            throw new Exception('Length is null');
        }
        return $this->length;
    }

    public function getValidatedDistance(): float
    {
        if ($this->distance === null) {
            throw new Exception('Distance is null');
        }
        return $this->distance;
    }

    public function getValidatedCablesPlacement(): CablesPlacement
    {
        if ($this->cablesPlacement === null) {
            throw new Exception('Cables placement is null');
        }
        return $this->cablesPlacement;
    }

    public function getValidatedExtensionType(): ExtensionType
    {
        if ($this->extensionType === null) {
            throw new Exception('Extension type is null');
        }
        return $this->extensionType;
    }

    public function getValidatedExtension(): float
    {
        if ($this->extension === null) {
            throw new Exception('Extension is null');
        }
        return $this->extension;
    }
}
