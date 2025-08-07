<?php

namespace App\Http\Resources\users;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

class GetUserDetailsResource extends BaseResource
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
        ] + $this->commonResponse();
    }
}
