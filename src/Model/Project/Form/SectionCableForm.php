<?php

namespace App\Model\Project\Form;

use LogicException;
use Symfony\Component\Validator\Constraints as Assert;

class SectionCableForm
{
    public function __construct(
        public readonly ?int $id,
        #[Assert\NotBlank]
        public readonly ?int $cableId,
        #[Assert\NotBlank]
        public readonly ?int $units,
    ) {
    }

    public static function fromJson(array $json): self
    {
        $sectionCableId = $json['sectionCableId'] ?? null;
        if ($sectionCableId !== null && str_contains($sectionCableId, '-')) {
            $sectionCableId = null;
        }
        return new self(
            $sectionCableId,
            $json['id'] ?? null,
            $json['units'] ?? null
        );
    }

    public function getValidatedCableId(): int
    {
        if ($this->cableId === null) {
            throw new LogicException('cableId is null');
        }
        return $this->cableId;
    }

    public function getValidatedUnits(): int
    {
        if ($this->units === null) {
            throw new LogicException('units is null');
        }
        return $this->units;
    }
}
