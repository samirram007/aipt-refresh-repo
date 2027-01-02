<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuccessResource extends JsonResource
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
        $this->message = $message ?? 'Record processed successfully';
        $this->successCode = $successCode;
        $this->httpStatus = $httpStatus ?? $successCode;
    }

    public function toResponse($request)
    {
        return parent::toResponse($request)->setStatusCode($this->httpStatus ?? $this->successCode);
    }

    public function toArray(Request $request): array
    {
        if ($this->resource === null) {
            return [];
        }

        if (is_array($this->resource)) {
            return $this->resource;
        }

        if (is_object($this->resource) && method_exists($this->resource, 'toArray')) {
            return $this->resource->toArray();
        }

        return (array) $this->resource;
    }

    public function with(Request $request): array
    {
        return [
            'status' => true,
            'code' => $this->successCode,
            'message' => $this->message,
        ];
    }
}
