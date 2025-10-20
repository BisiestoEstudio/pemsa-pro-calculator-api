<?php

namespace App\Model\Project\Form;

use LogicException;
use Symfony\Component\Validator\Constraints as Assert;

class ProjectForm
{
    public function __construct(
        public readonly ?int $id,
        #[Assert\NotBlank]
        public readonly ?string $name,
        public readonly ?string $description,
        public readonly bool $hasDeprecatedInfo
    ) {
    }


    public static function fromJson(array $json): self
    {
        return new self(
            $json['id'] ?? null,
            $json['name'] ?? null,
            $json['description'] ?? null,
            $json['hasDeprecatedInfo'] ?? false,
        );
    }

    public function getValidatedName(): string
    {
        if ($this->name === null) {
            throw new LogicException('name is null');
        }
        return $this->name;
    }
}
