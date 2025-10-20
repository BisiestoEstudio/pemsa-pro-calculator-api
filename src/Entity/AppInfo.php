<?php

namespace App\Entity;

use App\Repository\AppInfoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AppInfoRepository::class)]
class AppInfo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    public function __construct(
        #[ORM\Column(type: 'integer')]
        private int $updatedFromPimAt,
        #[ORM\Column(type: 'boolean')]
        private bool $isUpdating = false,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function isUpdating(): bool
    {
        return $this->isUpdating;
    }

    public function setIsUpdating(bool $isUpdating): self
    {
        $this->isUpdating = $isUpdating;

        return $this;
    }

    public function finishUpdate(int $updatedFromPimAt): self
    {
        $this->updatedFromPimAt = $updatedFromPimAt;
        $this->isUpdating = false;
        return $this;
    }
}
