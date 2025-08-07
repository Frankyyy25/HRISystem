<?php

namespace App\Http\Resources\common;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

class AuthResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'users_data' => $this->resource['users_data'] ?? [],
        ] + $this->commonResponse();
    }
}
