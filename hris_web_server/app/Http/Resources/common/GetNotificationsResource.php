<?php

namespace App\Http\Resources\common;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

class GetNotificationsResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->resource['data'] ?? [],
            'has_next' => $this->resource['has_next'] ?? false,
        ] + $this->commonResponse();
    }
}
