<?php

namespace App\Entity;

use App\Repository\FlangeRepository;
use Doctrine\ORM\Mapping as ORM;
use LogicException;

#[ORM\Entity(repositoryClass: FlangeRepository::class)]
class Flange
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    public function __construct(
        #[ORM\Column(type: 'float')]
        private float $name,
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
            throw new LogicException('Avoid calling this method if you are not sure that the object already has an id');
        }
        return $this->id;
    }

    public function getName(): float
    {
        return $this->name;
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
}
