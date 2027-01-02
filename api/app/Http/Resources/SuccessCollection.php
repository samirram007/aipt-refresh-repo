<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class SuccessCollection extends ResourceCollection
{
    protected string $message;

    protected int $successCode;

    protected ?int $httpStatus;

    public function __construct(
        $resource,
        ?string $message = null,
        int $successCode = 200,
        ?int $httpStatus = null
    ) {
        parent::__construct($resource);
        $this->message = $message ?? 'Records fetched successfully';
        $this->successCode = $successCode;
        $this->httpStatus = $httpStatus ?? $successCode;
    }

    public function toResponse($request)
    {
        return parent::toResponse($request)->setStatusCode($this->httpStatus ?? $this->successCode);
    }

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }

    public function with(Request $request): array
    {
        return [
            'status' => true,
            'code' => $this->successCode,
            'message' => $this->message.' ('.$this->collection->count().' record(s))',
        ];
    }
}
