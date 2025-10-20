<?php

namespace App\Model\Project;

class FinishView
{
    public function __construct(
        public readonly int $id,
        public readonly string $reference,
        public readonly string $name
    ) {
    }
}
