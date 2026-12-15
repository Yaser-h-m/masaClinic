<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'clinic.dashboard.view' => 'View clinic dashboard',
            'clinic.patients.view' => 'View patients',
            'clinic.patients.create' => 'Create patients',
            'clinic.patients.update' => 'Update patients',
            'clinic.appointments.view' => 'View appointments',
            'clinic.appointments.create' => 'Create appointments',
            'clinic.appointments.update' => 'Update appointments',
            'clinic.sessions.create' => 'Record treatment sessions',
            'clinic.users.manage' => 'Manage clinic users',
            'clinic.settings.manage' => 'Manage homepage content',
        ];

        foreach ($permissions as $name => $label) {
            Permission::updateOrCreate(['name' => $name], ['label' => $label]);
        }

        $allPermissions = array_keys($permissions);
        $rolePermissions = [
            'admin' => $allPermissions,
            'doctor' => array_values(array_diff($allPermissions, ['clinic.users.manage', 'clinic.settings.manage'])),
            'receptionist' => [
                'clinic.dashboard.view',
                'clinic.patients.view',
                'clinic.patients.create',
                'clinic.patients.update',
                'clinic.appointments.view',
                'clinic.appointments.create',
                'clinic.appointments.update',
            ],
        ];

        foreach ($rolePermissions as $name => $grants) {
            $role = Role::updateOrCreate(['name' => $name], ['label' => str($name)->headline()]);
            $role->permissions()->sync(Permission::whereIn('name', $grants)->pluck('id'));
        }
    }
}
