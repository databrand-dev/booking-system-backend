<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponse;

    /**
     * Return the authenticated user
     */
    public function __invoke(Request $request): JsonResponse
    {
        $userResource = new UserResource($request->user());
        return $this->successResponse($userResource);
    }
}
