<?php

namespace App\Model\Project;

class ProjectView
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly array $sections,
        public readonly bool $hasDeprecatedInfo
    ) {
    }
}
