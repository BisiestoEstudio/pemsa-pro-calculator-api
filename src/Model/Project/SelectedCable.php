<?php

namespace App\Model\Project;

use App\Entity\Cable;

class SelectedCable
{
    public function __construct(
        public readonly Cable $cable,
        public readonly int $units
    ) {
    }
}
