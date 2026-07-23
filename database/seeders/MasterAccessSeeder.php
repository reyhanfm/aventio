<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class MasterAccessSeeder extends Seeder
{
    public function run(): void
    {
        $modules = ['master-user', 'master-role', 'master-permission', 'master-menu-sidebar'];
        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "{$module}.{$action}", 'guard_name' => 'web']);
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            ['name' => 'Administrator', 'password' => bcrypt('password'), 'is_active' => true]
        );
        $admin->assignRole($superAdmin);

        // Contoh menu sidebar dasar untuk 4 modul Master
        $menus = [
            ['name' => 'Master User', 'route' => 'master-user.index', 'icon' => 'master-user', 'permission_name' => 'master-user.view', 'sort_order' => 1],
            ['name' => 'Master Role', 'route' => 'master-role.index', 'icon' => 'master-role', 'permission_name' => 'master-role.view', 'sort_order' => 2],
            ['name' => 'Master Permission', 'route' => 'master-permission.index', 'icon' => 'master-permission', 'permission_name' => 'master-permission.view', 'sort_order' => 3],
            ['name' => 'Master Menu Sidebar', 'route' => 'master-menu-sidebar.index', 'icon' => 'master-menu-sidebar', 'permission_name' => 'master-menu-sidebar.view', 'sort_order' => 4],
        ];

        foreach ($menus as $menu) {
            DB::table('TB_M_MENU_SIDEBAR')->updateOrInsert(
                ['route' => $menu['route']],
                $menu + ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
