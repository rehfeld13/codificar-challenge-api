<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_projects(): void
    {
        Project::factory()->count(3)->create();

        $response = $this->getJson('/api/projects?per_page=10&sort_by=created_at&sort_order=desc');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'current_page',
                'data' => [
                    '*' => ['id', 'name', 'description', 'start_date', 'expected_end_date', 'status', 'created_at', 'updated_at']
                ],
                'first_page_url',
                'last_page_url',
                'per_page',
                'total'
            ]);
    }

    public function test_can_create_project(): void
    {
        $data = [
            'name' => 'Test Project',
            'description' => 'Test Description',
            'start_date' => '2025-01-01',
            'expected_end_date' => '2025-12-31',
            'status' => ProjectStatus::PLANNING->value,
        ];

        $response = $this->postJson('/api/projects', $data);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Test Project']);

        $this->assertDatabaseHas('projects', ['name' => 'Test Project']);
    }

    public function test_can_show_project(): void
    {
        $project = Project::factory()->create();

        $response = $this->getJson("/api/projects/{$project->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $project->id]);
    }

    public function test_can_update_project(): void
    {
        $project = Project::factory()->create();

        $data = ['name' => 'Updated Project'];

        $response = $this->putJson("/api/projects/{$project->id}", $data);

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Project']);

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'name' => 'Updated Project']);
    }

    public function test_can_delete_project(): void
    {
        $project = Project::factory()->create();

        $response = $this->deleteJson("/api/projects/{$project->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_validates_required_fields_on_create(): void
    {
        $response = $this->postJson('/api/projects', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'start_date', 'expected_end_date', 'status']);
    }

    public function test_validates_end_date_after_start_date(): void
    {
        $data = [
            'name' => 'Test Project',
            'start_date' => '2025-12-31',
            'expected_end_date' => '2025-01-01',
            'status' => ProjectStatus::PLANNING->value,
        ];

        $response = $this->postJson('/api/projects', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['expected_end_date']);
    }

    public function test_can_filter_projects_by_status(): void
    {
        Project::factory()->create(['status' => ProjectStatus::PLANNING]);
        Project::factory()->create(['status' => ProjectStatus::IN_PROGRESS]);

        $response = $this->getJson('/api/projects?status=planning&per_page=10&sort_by=created_at&sort_order=desc');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }

    public function test_can_search_projects(): void
    {
        Project::factory()->create(['name' => 'Laravel Project']);
        Project::factory()->create(['name' => 'React Project']);

        $response = $this->getJson('/api/projects?search=Laravel&per_page=10&sort_by=created_at&sort_order=desc');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }
}

