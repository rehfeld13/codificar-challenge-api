<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Repositories\TaskRepository;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepository $repository
    ) {}

    public function index(TaskRequest $request): JsonResponse
    {
        return response()->json(
            $this->repository->paginate($request)
        );
    }

    public function store(TaskRequest $request): JsonResponse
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

    public function update(TaskRequest $request, int $id): JsonResponse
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

