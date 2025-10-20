<?php

namespace App\Model\Shared;

use Exception;
use Throwable;

class ImportFromSalesLayerException extends Exception
{
    public function __construct(
        string $message,
        ?Throwable $previousException,
        public readonly array $json
    ) {
        parent::__construct($message, 0, $previousException);
    }
}
