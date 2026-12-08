<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // User management
            ['name' => 'user.view',   'display_name' => 'View Users',   'module' => 'user'],
            ['name' => 'user.create', 'display_name' => 'Create Users', 'module' => 'user'],
            ['name' => 'user.edit',   'display_name' => 'Edit Users',   'module' => 'user'],
            ['name' => 'user.delete', 'display_name' => 'Delete Users', 'module' => 'user'],
            ['name' => 'user.assign_role', 'display_name' => 'Assign Roles to Users', 'module' => 'user'],
            ['name' => 'user.activate', 'display_name' => 'Activate/Deactivate Users', 'module' => 'user'],

            // Role & Permission management
            ['name' => 'role.view',   'display_name' => 'View Roles',        'module' => 'role'],
            ['name' => 'role.create', 'display_name' => 'Create Roles',      'module' => 'role'],
            ['name' => 'role.edit',   'display_name' => 'Edit Roles',        'module' => 'role'],
            ['name' => 'role.delete', 'display_name' => 'Delete Roles',      'module' => 'role'],
            ['name' => 'role.assign_permission', 'display_name' => 'Assign Permissions', 'module' => 'role'],

            // Division management
            ['name' => 'division.view',   'display_name' => 'View Divisions',   'module' => 'division'],
            ['name' => 'division.create', 'display_name' => 'Create Divisions', 'module' => 'division'],
            ['name' => 'division.edit',   'display_name' => 'Edit Divisions',   'module' => 'division'],
            ['name' => 'division.delete', 'display_name' => 'Delete Divisions', 'module' => 'division'],

            // Manpower Request
            ['name' => 'request.view',   'display_name' => 'View Requests',   'module' => 'request'],
            ['name' => 'request.create', 'display_name' => 'Create Requests', 'module' => 'request'],
            ['name' => 'request.edit',   'display_name' => 'Edit Requests',   'module' => 'request'],
            ['name' => 'request.delete', 'display_name' => 'Delete Requests', 'module' => 'request'],
            ['name' => 'request.submit', 'display_name' => 'Submit Requests', 'module' => 'request'],
            ['name' => 'request.cancel', 'display_name' => 'Cancel Requests', 'module' => 'request'],

            // Approval
            ['name' => 'approval.sdm',      'display_name' => 'Approve as SDM',      'module' => 'approval'],
            ['name' => 'approval.finance',   'display_name' => 'Approve as Finance',  'module' => 'approval'],
            ['name' => 'approval.pimpinan',  'display_name' => 'Approve as Pimpinan', 'module' => 'approval'],
            ['name' => 'approval.view',      'display_name' => 'View Approvals',      'module' => 'approval'],
            ['name' => 'approval.history',   'display_name' => 'View Approval History', 'module' => 'approval'],

            // Vacancy
            ['name' => 'vacancy.view',    'display_name' => 'View Vacancies',    'module' => 'vacancy'],
            ['name' => 'vacancy.create',  'display_name' => 'Create Vacancies',  'module' => 'vacancy'],
            ['name' => 'vacancy.update',  'display_name' => 'Update Vacancies',  'module' => 'vacancy'],
            ['name' => 'vacancy.publish', 'display_name' => 'Publish Vacancies', 'module' => 'vacancy'],
            ['name' => 'vacancy.close',   'display_name' => 'Close Vacancies',   'module' => 'vacancy'],
            ['name' => 'vacancy.cancel',  'display_name' => 'Cancel Vacancies',  'module' => 'vacancy'],
            ['name' => 'vacancy.delete',  'display_name' => 'Delete Vacancies',  'module' => 'vacancy'],

            // Candidate
            ['name' => 'candidate.view',            'display_name' => 'View Candidates',           'module' => 'candidate'],
            ['name' => 'candidate.create',          'display_name' => 'Create Candidates',         'module' => 'candidate'],
            ['name' => 'candidate.update',          'display_name' => 'Update Candidates',         'module' => 'candidate'],
            ['name' => 'candidate.archive',         'display_name' => 'Archive Candidates',        'module' => 'candidate'],
            ['name' => 'candidate.change-status',   'display_name' => 'Change Candidate Status',   'module' => 'candidate'],
            ['name' => 'candidate.upload-document', 'display_name' => 'Upload Candidate Documents', 'module' => 'candidate'],
            ['name' => 'candidate.download-document', 'display_name' => 'Download Candidate Documents', 'module' => 'candidate'],
            ['name' => 'candidate.delete-document', 'display_name' => 'Delete Candidate Documents', 'module' => 'candidate'],
            ['name' => 'candidate.delete',          'display_name' => 'Delete Candidates',         'module' => 'candidate'],

            // Criteria & SPK
            ['name' => 'criteria.view',   'display_name' => 'View Criteria',   'module' => 'criteria'],
            ['name' => 'criteria.create', 'display_name' => 'Create Criteria', 'module' => 'criteria'],
            ['name' => 'criteria.edit',   'display_name' => 'Edit Criteria',   'module' => 'criteria'],
            ['name' => 'criteria.delete', 'display_name' => 'Delete Criteria', 'module' => 'criteria'],
            ['name' => 'ahp.run',         'display_name' => 'Run AHP Calculation',   'module' => 'spk'],
            ['name' => 'topsis.run',      'display_name' => 'Run TOPSIS Calculation', 'module' => 'spk'],
            ['name' => 'spk.view',        'display_name' => 'View Selection Results', 'module' => 'spk'],

            // Reports
            ['name' => 'report.view',   'display_name' => 'View Reports',   'module' => 'report'],
            ['name' => 'report.export', 'display_name' => 'Export Reports', 'module' => 'report'],

            // Audit Log
            ['name' => 'auditlog.view', 'display_name' => 'View Audit Logs', 'module' => 'audit'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm['name']], $perm);
        }

        $this->assignRolePermissions();
    }

    private function assignRolePermissions(): void
    {
        $map = [
            'admin' => Permission::pluck('id')->toArray(),

            'sdm' => Permission::where(function ($q) {
                $q->whereIn('module', [
                    'request', 'approval', 'vacancy', 'candidate', 'criteria', 'spk', 'report',
                ])->orWhere('name', 'division.view');
            })->pluck('id')->toArray(),

            'finance' => Permission::whereIn('name', [
                'request.view', 'approval.finance', 'approval.view', 'report.view',
                'vacancy.view',
            ])->pluck('id')->toArray(),

            'pimpinan' => Permission::whereIn('name', [
                'request.view', 'approval.pimpinan', 'approval.view', 'report.view',
                'vacancy.view',
            ])->pluck('id')->toArray(),

            'requester' => Permission::whereIn('name', [
                'request.view', 'request.create', 'request.edit', 'request.submit',
                'request.cancel', 'approval.view', 'vacancy.view',
            ])->pluck('id')->toArray(),
        ];

        foreach ($map as $roleName => $permissionIds) {
            $role = Role::where('name', $roleName)->first();
            $role?->permissions()->sync($permissionIds);
        }
    }
}
