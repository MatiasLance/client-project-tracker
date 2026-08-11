<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_projects(): void
    {
        Project::factory()->count(2)->create();

        $this->getJson('/projects')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_it_creates_a_project(): void
    {
        $payload = [
            'client_name' => 'Acme Corp',
            'project_name' => 'Website Refresh',
            'description' => 'Marketing site update',
            'status' => 'Planning',
            'priority' => 'High',
            'start_date' => '2026-08-01',
            'due_date' => '2026-09-01',
        ];

        $this->postJson('/projects', $payload)
            ->assertCreated()
            ->assertJsonPath('data.client_name', 'Acme Corp')
            ->assertJsonPath('data.project_name', 'Website Refresh');

        $this->assertDatabaseHas('projects', [
            'client_name' => 'Acme Corp',
            'project_name' => 'Website Refresh',
        ]);
    }

    public function test_it_validates_required_fields_and_date_order(): void
    {
        $this->postJson('/projects', [
            'client_name' => '',
            'project_name' => '',
            'status' => 'Unknown',
            'priority' => 'Critical',
            'start_date' => '2026-09-01',
            'due_date' => '2026-08-01',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['client_name', 'project_name', 'status', 'priority', 'due_date']);
    }

    public function test_it_updates_and_deletes_a_project(): void
    {
        $project = Project::factory()->create([
            'client_name' => 'Old Client',
            'project_name' => 'Old Project',
            'status' => 'Planning',
            'priority' => 'Low',
        ]);

        $this->putJson("/projects/{$project->id}", [
            'client_name' => 'New Client',
            'project_name' => 'New Project',
            'description' => 'Updated scope',
            'status' => 'In Progress',
            'priority' => 'Medium',
            'start_date' => '2026-08-01',
            'due_date' => '2026-10-01',
        ])
            ->assertOk()
            ->assertJsonPath('data.client_name', 'New Client')
            ->assertJsonPath('data.status', 'In Progress');

        $this->deleteJson("/projects/{$project->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Project deleted successfully.');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
}
