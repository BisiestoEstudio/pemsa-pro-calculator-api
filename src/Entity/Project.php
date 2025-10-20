<?php

namespace App\Entity;

use App\Model\Project\Form\ProjectForm;
use App\Repository\ProjectRepository;
use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\ORM\Mapping as ORM;
use LogicException;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'integer')]
    private int $userId;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'integer')]
    private int $createdAt;

    #[ORM\Column(type: 'integer')]
    private int $updatedAt;

    #[ORM\Column(type: 'boolean', options: ['default' => 'false'])]
    private bool $hasDeprecatedInfo = false;

    public function __construct(string $name, int $userId, ?string $description = null)
    {
        $this->name = $name;
        $this->userId = $userId;
        $this->description = $description;
        $now = new DateTimeImmutable();
        $this->createdAt = $now->getTimestamp();
        $this->updatedAt = $now->getTimestamp();
    }

    public static function createWithUser(int $userId, ): self
    {
        $now = new DateTimeImmutable();
        return new self($now->format('Y-m-d H:i'), $userId);
    }

    public function clone(): self
    {
        return new self(
            sprintf('%s (1)', $this->name),
            $this->userId,
            $this->description
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }


    public function getSafeId(): int
    {
        if ($this->id === null) {
            throw new LogicException('Avoid calling getId on a project without id');
        }
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getCreatedAt(): int
    {
        return $this->createdAt;
    }

    public function setCreatedAt(int $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): int
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(int $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getUpdatedAtAsDate(): ?DateTimeInterface
    {
        return (new DateTime())->setTimestamp($this->updatedAt);
    }

    public function getCreatedAtAsDate(): DateTimeInterface
    {
        return (new DateTime())->setTimestamp($this->createdAt);
    }

    public function updateFromForm(ProjectForm $projectForm): self
    {
        $now = new DateTimeImmutable();
        $this->name = $projectForm->getValidatedName();
        $this->description = $projectForm->description;
        $this->updatedAt = $now->getTimestamp();
        $this->hasDeprecatedInfo = $projectForm->hasDeprecatedInfo;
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
