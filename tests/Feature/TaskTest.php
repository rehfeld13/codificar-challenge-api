<?php

namespace Tests\Feature;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_tasks(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks?per_page=10&sort_by=created_at&sort_order=desc');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'current_page',
                'data' => [
                    '*' => ['id', 'title', 'description', 'project_id', 'responsible', 'priority', 'status', 'deadline', 'created_at', 'updated_at']
                ],
                'first_page_url',
                'last_page_url',
                'per_page',
                'total'
            ]);
    }

    public function test_can_create_task(): void
    {
        $project = Project::factory()->create();

        $data = [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'project_id' => $project->id,
            'responsible' => 'John Doe',
            'priority' => TaskPriority::HIGH->value,
            'status' => TaskStatus::TODO->value,
            'deadline' => '2025-12-31',
        ];

        $response = $this->postJson('/api/tasks', $data);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'Test Task']);

        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
    }

    public function test_can_show_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $task->id]);
    }

    public function test_can_update_task(): void
    {
        $task = Task::factory()->create();

        $data = ['title' => 'Updated Task'];

        $response = $this->putJson("/api/tasks/{$task->id}", $data);

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Updated Task']);

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated Task']);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_validates_required_fields_on_create(): void
    {
        $response = $this->postJson('/api/tasks', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'project_id', 'responsible', 'priority', 'status']);
    }

    public function test_validates_project_exists(): void
    {
        $data = [
            'title' => 'Test Task',
            'project_id' => 99999,
            'responsible' => 'John Doe',
            'priority' => TaskPriority::HIGH->value,
            'status' => TaskStatus::TODO->value,
        ];

        $response = $this->postJson('/api/tasks', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['project_id']);
    }

    public function test_can_filter_tasks_by_status(): void
    {
        $project = Project::factory()->create();
        Task::factory()->create(['project_id' => $project->id, 'status' => TaskStatus::TODO]);
        Task::factory()->create(['project_id' => $project->id, 'status' => TaskStatus::IN_PROGRESS]);

        $response = $this->getJson('/api/tasks?status=todo&per_page=10&sort_by=created_at&sort_order=desc');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }

    public function test_can_filter_tasks_by_priority(): void
    {
        $project = Project::factory()->create();
        Task::factory()->create(['project_id' => $project->id, 'priority' => TaskPriority::CRITICAL]);
        Task::factory()->create(['project_id' => $project->id, 'priority' => TaskPriority::LOW]);

        $response = $this->getJson('/api/tasks?priority=critical&per_page=10&sort_by=created_at&sort_order=desc');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }

    public function test_can_filter_tasks_by_project(): void
    {
        $project1 = Project::factory()->create();
        $project2 = Project::factory()->create();
        Task::factory()->count(2)->create(['project_id' => $project1->id]);
        Task::factory()->create(['project_id' => $project2->id]);

        $response = $this->getJson("/api/tasks?project_id={$project1->id}&per_page=10&sort_by=created_at&sort_order=desc");

        $response->assertStatus(200);
        $this->assertEquals(2, count($response->json('data')));
    }

    public function test_can_search_tasks(): void
    {
        $project = Project::factory()->create();
        Task::factory()->create(['project_id' => $project->id, 'title' => 'Laravel Task']);
        Task::factory()->create(['project_id' => $project->id, 'title' => 'React Task']);

        $response = $this->getJson('/api/tasks?search=Laravel&per_page=10&sort_by=created_at&sort_order=desc');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }

    public function test_deleting_project_cascades_to_tasks(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->create(['project_id' => $project->id]);

        $project->delete();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}

