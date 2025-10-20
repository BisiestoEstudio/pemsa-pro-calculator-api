<?php

namespace App\Entity;

use App\Repository\CableRepository;
use Doctrine\ORM\Mapping as ORM;
use LogicException;
use Symfony\Component\String\Slugger\AsciiSlugger;

#[ORM\Entity(repositoryClass: CableRepository::class)]
class Cable
{
    public const USER_CABLES_MANUFACTURER = 'userCables';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 1024)]
    private string $reference;

    private bool $hasBeenUpdated = false;

    public function __construct(
        #[ORM\Column(type: 'string', length: 255)]
        private string $manufacturer,
        #[ORM\Column(type: 'string', length: 255)]
        private string $name,
        #[ORM\Column(type: 'string', length: 255)]
        private string $brand,
        #[ORM\Column(type: 'string', length: 255)]
        private string $conductingSection,
        #[ORM\Column(type: 'float')]
        private float $diameter,
        #[ORM\Column(type: 'float')]
        private float $weight,
        #[ORM\Column(type: 'integer', nullable: true)]
        private ?int $userId,
        #[ORM\Column(type: 'integer', nullable: true)]
        private ?int $updatedFromPimAt = null,
        #[ORM\Column(type: 'text', nullable: true)]
        private ?string $notes = null,
    ) {
        $this->reference = $this::calculateReference($this->manufacturer, $this->name, $this->conductingSection);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSafeId(): int
    {
        if ($this->id === null) {
            throw new LogicException('Avoid calling getId on a cable without id');
        }
        return $this->id;
    }

    public function getManufacturer(): string
    {
        return $this->manufacturer;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function getConductingSection(): string
    {
        return $this->conductingSection;
    }

    public function getDiameter(): float
    {
        return $this->diameter;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function update(array $fields): self
    {
        $previousDiameter = $this->diameter;
        $previousWeight = $this->weight;
        $previousBrand = $this->brand;

        $this->manufacturer = $fields['manufacturer'] ?? $this->manufacturer;
        $this->name = $fields['name'] ?? $this->name;
        $this->brand = $fields['brand'] ?? $this->brand;
        $this->conductingSection = $fields['conductingSection'] ?? $this->conductingSection;
        $this->diameter = $fields['diameter'] ?? $this->diameter;
        $this->weight = $fields['weight'] ?? $this->weight;
        $this->notes = $fields['notes'] ?? $this->notes;
        $this->updatedFromPimAt = $fields['updatedFromPimAt'] ?? $this->updatedFromPimAt;
        $this->reference = $this::calculateReference($this->manufacturer, $this->name, $this->conductingSection);
        $this->hasBeenUpdated = $previousDiameter !== $this->diameter ||
            $previousWeight !== $this->weight ||
            $previousBrand !== $this->brand;
        return $this;
    }


    public static function calculateReference(string $manufacturer, string $name, string $conductingSection): string
    {
        $slugger = new AsciiSlugger();
        $manufacturerSlug = $slugger->slug($manufacturer)->lower()->toString();
        return sprintf('%s-%s%s', $manufacturerSlug, $name, $conductingSection);
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function hasBeenUpdated(): bool
    {
        return $this->hasBeenUpdated;
    }
}
