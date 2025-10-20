<?php

namespace App\Model\Shared;

class ApiResponseData
{

    public function __construct(
        public readonly bool $success,
        public readonly string $message,
        public readonly mixed $data,
        public readonly string|int|null $errorCode = null
    ) {
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'errorCode' => $this->errorCode,
            'data' => $this->data
        ];
    }
}
