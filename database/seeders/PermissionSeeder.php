<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    protected array $rolePermissions = [];

    public function run(): void
    {
        $this->createMenuPermissions();

        $this->defineRolePermissions();

        $this->assignPermissionsToRoles();
    }

    private function createMenuPermissions(): void
    {
        Permission::create([
            'name' => 'menu.dashboard',
            'description' => 'Ver en el menú la sección de dashboard',
            'group_name' => 'Dashboard',
        ]);

        Permission::create([
            'name' => 'menu.users',
            'description' => 'Ver en el menú la sección de usuarios',
            'group_name' => 'Usuarios',
        ]);
    }

    private function defineRolePermissions(): void
    {
        $this->rolePermissions[RoleEnum::SUPER_ADMIN->value] = [
            'menu.dashboard',
            'menu.users',
        ];

        $this->rolePermissions[RoleEnum::PLANNER->value] = [
            'menu.dashboard',
        ];

        $this->rolePermissions[RoleEnum::USER->value] = [
            'menu.dashboard',
        ];
    }

    private function assignPermissionsToRoles(): void
    {
        foreach ($this->rolePermissions as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->first();

            if ($role) {
                $permissionModels = Permission::whereIn('name', $permissions)->get();
                $role->syncPermissions($permissionModels);
            }
        }
    }
}