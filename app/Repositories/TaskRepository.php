<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class TaskRepository
{
    public function __construct(
        protected Task $model
    ) {}

    public function paginate(Request $request): LengthAwarePaginator
    {
        return $this->model
            ->when($request->project_id, fn($q) => $q->where('project_id', $request->project_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->responsible, fn($q) => $q->where('responsible', 'like', "%{$request->responsible}%"))
            ->when($request->deadline_from, fn($q) => $q->where('deadline', '>=', $request->deadline_from))
            ->when($request->deadline_to, fn($q) => $q->where('deadline', '<=', $request->deadline_to))
            ->when($request->search, fn($q) => $q->where(fn($query) => 
                $query->where('title', 'like', "%{$request->search}%")
                      ->orWhere('description', 'like', "%{$request->search}%")
            ))
            ->orderBy($request->sort_by, $request->sort_order)
            ->paginate($request->per_page)
            ->appends($request->query());
    }

    public function find(int $id): ?Task
    {
        return $this->model->find($id);
    }

    public function findOrFail(int $id): Task
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Task
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Task
    {
        $task = $this->findOrFail($id);
        $task->update($data);
        return $task->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->findOrFail($id)->delete();
    }
}
