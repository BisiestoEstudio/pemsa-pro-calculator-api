<?php

namespace App\Entity;

use App\Repository\TrayRepository;
use Doctrine\ORM\Mapping as ORM;
use LogicException;

#[ORM\Entity(repositoryClass: TrayRepository::class)]
class Tray
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[ORM\Embedded()]
    private ?int $id = null;

    /**
     * @param TranslatedField<string> $name
     * @param TranslatedField<string> $description
     * @param TranslatedField<string> $url
     * @param TranslatedField<string[]> $videos
     */
    public function __construct(
        #[ORM\Column(type: 'integer')]
        private int $finishId,
        #[ORM\Column(type: 'integer')]
        private int $flangeId,
        #[ORM\Column(type: 'integer')]
        private int $width,
        #[ORM\Column(type: 'string', length: 255)]
        private string $clientReference,
        #[ORM\Embedded(TranslatedField::class, columnPrefix: 'name_')]
        private TranslatedField $name,
        #[ORM\Embedded(TranslatedField::class, columnPrefix: 'description_')]
        private TranslatedField $description,
        #[ORM\Column(type: 'text', length: 2048)]
        private string $image,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $weight,
        #[ORM\Column(type: 'float')]
        private float $usefulSection,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $load1m,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $load2m,
        #[ORM\Column(type: 'float', nullable: true)]
        private ?float $load15m,
        #[ORM\Column(type: 'integer')]
        private int $systemId,
        #[ORM\Embedded(TranslatedField::class, columnPrefix: 'url_')]
        private TranslatedField $url,
        #[ORM\Column(type: 'array')]
        private array $videosIds,
        #[ORM\Column(type: 'text', nullable: true)]
        private ?string $rvt,
        #[ORM\Column(type: 'text', nullable: true)]
        private ?string $acae,
        #[ORM\Column(type: 'text', nullable: true)]
        private ?string $bc3,
        #[ORM\Column(type: 'text', nullable: true)]
        private ?string $xls,
        #[ORM\Column(type: 'integer')]
        private int $updatedFromPimAt,
        #[ORM\Column(type: 'array')]
        private array $catalogsIds,
    ) {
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

    public function getFinishId(): int
    {
        return $this->finishId;
    }

    public function getFlangeId(): int
    {
        return $this->flangeId;
    }

    public function getWidth(): int
    {
        return $this->width;
    }

    public function getClientReference(): string
    {
        return $this->clientReference;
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
    public function getDescription(): TranslatedField
    {
        return $this->description;
    }

    public function getImage(): string
    {
        return $this->image;
    }

    public function getWeight(): ?float
    {
        return $this->weight;
    }

    public function getUsefulSection(): float
    {
        return $this->usefulSection;
    }

    public function getLoad1m(): ?float
    {
        return $this->load1m;
    }

    public function getLoad15m(): ?float
    {
        return $this->load15m;
    }

    public function getLoad2m(): ?float
    {
        return $this->load2m;
    }

    public function getSystemId(): int
    {
        return $this->systemId;
    }

    public function getMaxLoadForDistance(float $distance): ?float
    {
        if ($distance === 1.0) {
            return $this->load1m;
        } else if ($distance === 1.5) {
            return $this->load15m;
        } else if ($distance === 2.0) {
            return $this->load2m;
        } else if ($distance > 1 &&  $distance  < 1.5) {
            return $this->load15m;
        } else {
            return $this->load2m;
        }
    }

    /**
     * @return TranslatedField<string>
     */
    public function getUrl(): TranslatedField
    {
        return $this->url;
    }

    public function getRvt(): ?string
    {
        return $this->rvt;
    }

    public function getAcae(): ?string
    {
        return $this->acae;
    }

    public function getBc3(): ?string
    {
        return $this->bc3;
    }

    public function getXls(): ?string
    {
        return $this->xls;
    }

    public function getCatalogIds(): array
    {
        return $this->catalogsIds;
    }

    public function getVideosIds(): array
    {
        return $this->videosIds;
    }

    /**
     * @param TranslatedField<string> $name
     * @param TranslatedField<string> $description
     * @param TranslatedField<string> $url
     * @param TranslatedField<string[]> $videos
     * @param string[] $catalogsIds
     */
    public function update(
        int $finishId,
        int $flangeId,
        int $width,
        TranslatedField $name,
        TranslatedField $description,
        string $image,
        ?float $weight,
        float $usefulSection,
        ?float $load1m,
        ?float $load2m,
        ?float $load15m,
        int $systemId,
        TranslatedField $url,
        array $videosIds,
        ?string $rvt,
        ?string $acae,
        ?string $bc3,
        ?string $xls,
        int $updatedFromPimAt,
        array $catalogsIds
    ): self {
        $this->finishId = $finishId;
        $this->flangeId = $flangeId;
        $this->width = $width;
        $this->name = $name;
        $this->description = $description;
        $this->image = $image;
        $this->weight = $weight;
        $this->usefulSection = $usefulSection;
        $this->load1m = $load1m;
        $this->load2m = $load2m;
        $this->load15m = $load15m;
        $this->systemId = $systemId;
        $this->url = $url;
        $this->videosIds = $videosIds;
        $this->rvt = $rvt;
        $this->acae = $acae;
        $this->bc3 = $bc3;
        $this->xls = $xls;
        $this->updatedFromPimAt = $updatedFromPimAt;
        $this->catalogsIds = $catalogsIds;
        return $this;
    }

    public function getUpdatedFromPimAt(): int
    {
        return $this->updatedFromPimAt;
    }
}
