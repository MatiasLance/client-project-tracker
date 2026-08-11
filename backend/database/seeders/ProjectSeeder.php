<?php

namespace Database\Seeders;

use App\Enums\ProjectPriority;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        if (Project::query()->exists()) {
            return;
        }

        $projects = [
            [
                'client_name' => 'Northwind Digital',
                'project_name' => 'Brand Website Redesign',
                'description' => 'Rebuild the marketing site with a clearer content hierarchy and lead capture flow.',
                'status' => ProjectStatus::InProgress,
                'priority' => ProjectPriority::High,
                'start_date' => '2026-07-01',
                'due_date' => '2026-09-15',
            ],
            [
                'client_name' => 'Harbor Logistics',
                'project_name' => 'Operations Dashboard',
                'description' => 'Internal dashboard for shipment status and SLA tracking.',
                'status' => ProjectStatus::Planning,
                'priority' => ProjectPriority::Medium,
                'start_date' => '2026-08-10',
                'due_date' => '2026-11-30',
            ],
            [
                'client_name' => 'Cedar & Co.',
                'project_name' => 'E-commerce Launch',
                'description' => 'Launch storefront with inventory sync and checkout customization.',
                'status' => ProjectStatus::OnHold,
                'priority' => ProjectPriority::High,
                'start_date' => '2026-05-20',
                'due_date' => '2026-08-01',
            ],
            [
                'client_name' => 'Brightline Clinics',
                'project_name' => 'Patient Portal MVP',
                'description' => 'First release of appointment booking and secure messaging.',
                'status' => ProjectStatus::Completed,
                'priority' => ProjectPriority::Low,
                'start_date' => '2026-01-15',
                'due_date' => '2026-04-30',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
