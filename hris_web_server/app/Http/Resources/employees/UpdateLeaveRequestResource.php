<?php

namespace App\Http\Resources\employees;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;

class UpdateLeaveRequestResource extends BaseResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->commonResponse();
    }
}
