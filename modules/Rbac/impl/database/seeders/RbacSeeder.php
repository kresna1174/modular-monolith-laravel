<?php

namespace Modules\Rbac\Impl\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Rbac\Impl\Models\Permission;
use Modules\Rbac\Impl\Models\Menu;
use Modules\Rbac\Impl\Models\RolePermission;

class RbacSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Permissions
        $permissions = [
            'employee.read' => 'Melihat daftar karyawan',
            'employee.create' => 'Membuat data karyawan baru',
            'employee.delete' => 'Menghapus data karyawan',
            'department.read' => 'Melihat daftar departemen',
            'department.create' => 'Membuat departemen baru',
        ];

        $permissionModels = [];
        foreach ($permissions as $name => $desc) {
            $permissionModels[$name] = Permission::updateOrCreate(
                ['name' => $name],
                ['description' => $desc]
            );
        }

        // 2. Seed Menus
        // Top Level: Dashboard (No permission restriction)
        $dashboardMenu = Menu::updateOrCreate(
            ['name' => 'Dashboard'],
            [
                'route' => '/dashboard',
                'icon' => 'dashboard-icon',
                'parent_id' => null,
                'permission_id' => null,
                'order' => 1
            ]
        );

        // Top Level: Master Data (Group menu, no route)
        $masterDataMenu = Menu::updateOrCreate(
            ['name' => 'Master Data'],
            [
                'route' => '#',
                'icon' => 'database-icon',
                'parent_id' => null,
                'permission_id' => null,
                'order' => 2
            ]
        );

        // Sub Menu under Master Data: Department (Restricted by department.read)
        $departmentMenu = Menu::updateOrCreate(
            ['name' => 'Departemen'],
            [
                'route' => '/master/departments',
                'icon' => 'building-icon',
                'parent_id' => $masterDataMenu->id,
                'permission_id' => $permissionModels['department.read']->id,
                'order' => 1
            ]
        );

        // Top Level: Karyawan (Restricted by employee.read)
        $employeeMenu = Menu::updateOrCreate(
            ['name' => 'Karyawan'],
            [
                'route' => '/employees',
                'icon' => 'users-icon',
                'parent_id' => null,
                'permission_id' => $permissionModels['employee.read']->id,
                'order' => 3
            ]
        );

        // 3. Seed Role Permissions (Assume Role ID 1 = HRD, Role ID 2 = Admin IT)
        // Role 1 (HRD) Permissions:
        $hrdPermissions = [
            'employee.read',
            'employee.create',
            'department.read',
        ];
        
        RolePermission::where('role_id', 1)->delete();
        foreach ($hrdPermissions as $permName) {
            RolePermission::create([
                'role_id' => 1,
                'permission_id' => $permissionModels[$permName]->id,
            ]);
        }

        // Role 2 (Admin IT) Permissions:
        $adminPermissions = [
            'employee.read',
            'employee.create',
            'employee.delete',
            'department.read',
            'department.create',
        ];

        RolePermission::where('role_id', 2)->delete();
        foreach ($adminPermissions as $permName) {
            RolePermission::create([
                'role_id' => 2,
                'permission_id' => $permissionModels[$permName]->id,
            ]);
        }
    }
}

?>
