<?php

namespace App\Http\Resources\employees;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class ApplicationForLeaveResource extends BaseResource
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
