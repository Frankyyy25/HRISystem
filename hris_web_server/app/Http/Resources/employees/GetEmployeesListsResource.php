<?php

namespace App\Http\Resources\employees;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class GetEmployeesListsResource extends BaseResource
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
