<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Repositories\ProjectRepository;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectRepository $repository
    ) {}

    public function index(ProjectRequest $request): JsonResponse
    {
        return response()->json(
            $this->repository->paginate($request)
        );
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        return response()->json(
            $this->repository->create($request->validated()),
            201
        );
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(
            $this->repository->findOrFail($id)
        );
    }

    public function update(ProjectRequest $request, int $id): JsonResponse
    {
        return response()->json(
            $this->repository->update($id, $request->validated())
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->repository->delete($id);
        
        return response()->json([], 204);
    }
}


