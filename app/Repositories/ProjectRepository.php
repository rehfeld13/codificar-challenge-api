<?php

namespace App\Repositories;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class ProjectRepository
{
    public function __construct(
        protected Project $model
    ) {}

    public function paginate(Request $request): LengthAwarePaginator
    {
        return $this->model
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->start_date, fn($q) => $q->where('start_date', '>=', $request->start_date))
            ->when($request->end_date, fn($q) => $q->where('expected_end_date', '<=', $request->end_date))
            ->when($request->search, fn($q) => $q->where(fn($query) => 
                $query->where('name', 'like', "%{$request->search}%")
                      ->orWhere('description', 'like', "%{$request->search}%")
            ))
            ->orderBy($request->sort_by, $request->sort_order)
            ->paginate($request->per_page)
            ->appends($request->query());
    }

    public function find(int $id): ?Project
    {
        return $this->model->find($id);
    }

    public function findOrFail(int $id): Project
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Project
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Project
    {
        $project = $this->findOrFail($id);
        $project->update($data);
        return $project->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->findOrFail($id)->delete();
    }
}
