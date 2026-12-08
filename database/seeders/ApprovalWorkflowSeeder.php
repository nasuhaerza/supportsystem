<?php

namespace Database\Seeders;

use App\Models\ApprovalStep;
use App\Models\ApprovalWorkflow;
use App\Models\Role;
use Illuminate\Database\Seeder;

class ApprovalWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $workflow = ApprovalWorkflow::firstOrCreate(
            ['name' => 'Standard Manpower Request Approval'],
            [
                'description' => 'Default 3-step approval: SDM → Finance → Pimpinan',
                'is_active' => true,
            ]
        );

        $steps = [
            ['step_order' => 1, 'role' => 'sdm',      'step_name' => 'SDM Review'],
            ['step_order' => 2, 'role' => 'finance',   'step_name' => 'Finance Review'],
            ['step_order' => 3, 'role' => 'pimpinan',  'step_name' => 'Pimpinan Approval'],
        ];

        foreach ($steps as $step) {
            $role = Role::where('name', $step['role'])->first();

            if (! $role) {
                continue;
            }

            ApprovalStep::firstOrCreate(
                [
                    'approval_workflow_id' => $workflow->id,
                    'step_order' => $step['step_order'],
                ],
                [
                    'role_id' => $role->id,
                    'step_name' => $step['step_name'],
                ]
            );
        }

        $this->command?->info('Approval workflow seeded: '.$workflow->name);
    }
}
