<?php

namespace App\Http\Resources\employees;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

class GetLeavesSummaryResource extends BaseResource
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
            'is_owner_flg' => $this->resource['is_owner_flg'] ?? false,
        ] + $this->commonResponse();
    }
}
