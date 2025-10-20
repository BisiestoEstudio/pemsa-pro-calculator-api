<?php

namespace App\Entity;

use App\Enum\Locale;
use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: 'integer')]
        private int $id,
        #[ORM\Column(type: 'string', length: 255)]
        private string $name,
        #[ORM\Column(type: 'string', enumType: Locale::class, nullable: false, options: ['default' => 'es'])]
        private Locale $locale = Locale::SPANISH
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
    }

    public function getUserIdentifier(): string
    {
        return (string)$this->id;
    }

    public function getLocale(): Locale
    {
        return $this->locale;
    }

    public function patch(Locale $locale): self
    {
        $this->locale = $locale;
        return $this;
    }

    public function setName($name): self
    {
        $this->name = $name;

        return $this;
    }
}
