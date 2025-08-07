<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeesPersonalInfo;
use App\Http\Requests\employees\GetEmployeesListsRequest;
use App\Http\Resources\employees\GetEmployeesListsResource;
use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class GetEmployeesListsController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\GetEmployeesListsResource
     */
    #[Group(EndpointGroups::EMPLOYEES->value)]
    #[Endpoint('Get Employees Lists', 'This endpoint returns the lists of employees. Only HR can access this endpoint.', true)]
    public function __invoke(GetEmployeesListsRequest $request): GetEmployeesListsResource
    {
        //
        try {
            $post = $request->validated();

            $result = (new EmployeesPersonalInfo())->employeesLists($post);

            $res = [
                'data' => $result['data'],
                'has_next' => $result['has_next'],
                'status' => true,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return new GetEmployeesListsResource($res);
    }
}
