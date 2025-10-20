<?php

namespace App\Model\Catalog;

class CatalogView
{
    public function __construct(
        public readonly int $id,
        public readonly string $reference,
        public readonly ?string $name,
        public readonly ?string $link
    ) {
    }
}
