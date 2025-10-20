<?php

namespace App\Model\Cable;

use Exception;
use Symfony\Component\Validator\Constraints as Assert;

readonly class CableForm
{
    public function __construct(
        #[Assert\NotBlank]
        public ?string $manufacturer,
        #[Assert\NotBlank]
        public ?string $name,
        #[Assert\NotBlank]
        public ?string $brand,
        #[Assert\NotBlank]
        public ?string $conductingSection,
        #[Assert\NotBlank]
        public ?string $diameter,
        #[Assert\NotBlank]
        public ?string $weight
    ) {
    }

    public static function fromJson(array $json): self
    {
        return new self(
            $json['manufacturer'] ?? null,
            $json['name'] ?? null,
            $json['brand'] ?? null,
            $json['conductingSection'] ?? null,
            $json['diameter'] ?? null,
            $json['weight'] ?? null
        );
    }

    public function getValidatedManufacturer(): string
    {
        if ($this->manufacturer === null) {
            throw new Exception('Manufacturer is null');
        }
        return $this->manufacturer;
    }

    public function getValidatedName(): string
    {
        if ($this->name === null) {
            throw new Exception('Name is null');
        }
        return $this->name;
    }

    public function getValidatedBrand(): string
    {
        if ($this->brand === null) {
            throw new Exception('Brand is null');
        }
        return $this->brand;
    }

    public function getValidatedConductingSection(): string
    {
        if ($this->conductingSection === null) {
            throw new Exception('Conducting section is null');
        }
        return $this->conductingSection;
    }

    public function getValidatedDiameter(): string
    {
        if ($this->diameter === null) {
            throw new Exception('Diameter section is null');
        }
        return $this->diameter;
    }

    public function getValidatedWeight(): string
    {
        if ($this->weight === null) {
            throw new Exception('Weight section is null');
        }
        return $this->weight;
    }
}
