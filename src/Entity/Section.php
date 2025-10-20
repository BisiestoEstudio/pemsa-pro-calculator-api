<?php

namespace App\Entity;

use App\Enum\CablesPlacement;
use App\Enum\ExtensionType;
use App\Model\Project\SectionParameters;
use App\Repository\SectionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: SectionRepository::class)]
class Section
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: 'uuid', unique: true)]
        private Uuid $id,
        #[ORM\Column(type: 'integer')]
        private int $projectId,
        #[ORM\Column(type: 'integer')]
        private int $traySystemId,
        #[ORM\Column(type: 'string', enumType: CablesPlacement::class, nullable: false)]
        private CablesPlacement $cablesPlacement,
        #[ORM\Column(type: 'string', length: 255, nullable: true)]
        private ?string $name = null,
        #[ORM\Column(type: 'text', nullable: true)]
        private ?string $notes = null,
        #[ORM\Column(type: 'float')]
        private float $length = 3,
        #[ORM\Column(type: 'float')]
        private float $distance = 1.5,
        #[ORM\Column(type: 'string', enumType: ExtensionType::class, nullable: false, options: ['default' => 'normal'])]
        private ExtensionType $extensionType = ExtensionType::Normal,
        #[ORM\Column(type: 'float')]
        private float $extension = 10,
        #[ORM\Column(type: 'integer', nullable: true)]
        private ?int $finishId = null,
        #[ORM\Column(type: 'integer', nullable: true)]
        private ?int $trayId = null,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $totalSection = null,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $maxHeight = null,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $totalWeight = null,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $maxDiameter = null,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $loadInSpan = null,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $loadBySupport = null,
        #[ORM\Column(type: 'integer', nullable: false)]
        private int $position = 0
    ) {
    }

    public function clone(int $projectId): self
    {
        return new self(
            id: Uuid::v4(),
            name: $this->name,
            notes: $this->notes,
            projectId: $projectId,
            length: $this->length,
            distance: $this->distance,
            extension: $this->extension,
            extensionType: $this->extensionType,
            traySystemId: $this->traySystemId,
            finishId: $this->finishId,
            trayId: $this->trayId,
            cablesPlacement: $this->cablesPlacement,
            totalSection: $this->totalSection,
            maxHeight: $this->maxHeight,
            totalWeight: $this->totalWeight,
            maxDiameter: $this->maxDiameter,
            loadInSpan: $this->loadInSpan,
            loadBySupport: $this->loadBySupport,
            position: $this->position
        );
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getProjectId(): int
    {
        return $this->projectId;
    }

    public function getLength(): float
    {
        return $this->length;
    }

    public function getDistance(): float
    {
        return $this->distance;
    }

    public function getFinishId(): ?int
    {
        return $this->finishId;
    }

    public function getExtensionType(): ExtensionType
    {
        return $this->extensionType;
    }

    public function getExtension(): float
    {
        return $this->extension;
    }

    public function getTrayId(): ?int
    {
        return $this->trayId;
    }

    public function getCablesPlacement(): CablesPlacement
    {
        return $this->cablesPlacement;
    }

    public function getTotalSection(): ?float
    {
        return $this->totalSection;
    }

    public function setTotalSection(float $totalSection): self
    {
        $this->totalSection = $totalSection;

        return $this;
    }

    public function getMaxHeight(): ?float
    {
        return $this->maxHeight;
    }

    public function getTraySystemId(): int
    {
        return $this->traySystemId;
    }

    public function getTotalWeight(): ?float
    {
        return $this->totalWeight;
    }

    public function getMaxDiameter(): ?float
    {
        return $this->maxDiameter;
    }

    public function update(
        ?string $name,
        ?string $notes,
        int $traySystemId,
        ?int $finishId,
        float $length,
        float $distance,
        CablesPlacement $cablesPlacement,
        ExtensionType $extensionType,
        float $extension,
        ?int $trayId
    ): self {
        $this->name = $name;
        $this->notes = $notes;
        $this->traySystemId = $traySystemId;
        $this->finishId = $finishId;
        $this->length = $length;
        $this->distance = $distance;
        $this->cablesPlacement = $cablesPlacement;
        $this->extensionType = $extensionType;
        $this->extension = $extension;
        $this->trayId = $trayId;

        return $this;
    }

    public function setTotalWeight(float $totalWeight): self
    {
        $this->totalWeight = $totalWeight;

        return $this;
    }

    public function setMaxDiameter(float $maxDiameter): self
    {
        $this->maxDiameter = $maxDiameter;

        return $this;
    }

    public function getLoadBySupport(): ?float
    {
        return $this->loadBySupport;
    }

    public function getLoadInSpan(): ?float
    {
        return $this->loadInSpan;
    }

    public function getSpanCount(): float
    {
        return ceil($this->length / $this->distance);
    }

    public function calculateLoads(Tray $tray): self
    {
        $trayWeight = $tray->getWeight();
        if ($this->totalWeight === null || $trayWeight === null) {
            return $this;
        }
        $spanCount = $this->getSpanCount();
        $this->loadInSpan = ($this->totalWeight + $trayWeight) * $this->distance;
        $this->loadBySupport = ($this->loadInSpan * $spanCount) / ($spanCount + 1);
        return $this;
    }

    public function calculateMaxHeight(Tray $tray, SectionParameters $sectionParameters, int $widthIncrement): self
    {
        if ($this->cablesPlacement === CablesPlacement::WithoutSeparation) {
            $this->maxHeight = $sectionParameters->maxDiameter;
        } elseif ($this->cablesPlacement === CablesPlacement::WithSeparation) {
            $this->maxHeight = $sectionParameters->maxDiameter;
        } else {
            $trayWidth = $tray->getWidth();
            $maxDiameterHeightCondition =
                ceil(($sectionParameters->unitsOfCableWithMaxDiameter * $sectionParameters->maxDiameter) / ($trayWidth - $widthIncrement)) *
                $sectionParameters->maxDiameter;
            $heightCondition = ceil(($sectionParameters->totalDiameter) / ($trayWidth - $widthIncrement)) * $sectionParameters->averageDiameter;
            $this->maxHeight = ($maxDiameterHeightCondition > $heightCondition) ? $maxDiameterHeightCondition : $heightCondition;
        }
        return $this;
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getPosition(): int
    {
        return $this->position;
    }
}
