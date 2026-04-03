<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Menu bertingkat (parent tanpa route, child dengan route) untuk uji sidebar.
     */
    public function run(): void
    {
        Menu::whereNotNull('parent_id')->delete();
        Menu::query()->delete();

        $dashboard = Menu::create([
            'parent_id' => null,
            'label' => 'Dashboard',
            'icon' => 'mdi-view-dashboard-outline',
            'route_name' => null,
            'permission_name' => 'menu.group.dashboard',
            'sort_order' => 10,
        ]);

        Menu::create([
            'parent_id' => $dashboard->id,
            'label' => 'Ringkasan',
            'icon' => 'mdi-view-dashboard-variant',
            'route_name' => 'dashboard',
            'permission_name' => 'menu.dashboard.view',
            'sort_order' => 1,
        ]);

        $manajemen = Menu::create([
            'parent_id' => null,
            'label' => 'Manajemen',
            'icon' => 'mdi-folder-cog-outline',
            'route_name' => null,
            'permission_name' => 'menu.group.manajemen',
            'sort_order' => 20,
        ]);

        Menu::create([
            'parent_id' => $manajemen->id,
            'label' => 'Profil',
            'icon' => 'mdi-account-circle',
            'route_name' => 'profile.edit',
            'permission_name' => 'menu.profile.view',
            'sort_order' => 1,
        ]);

        Menu::create([
            'parent_id' => $manajemen->id,
            'label' => 'Menu master',
            'icon' => 'mdi-menu',
            'route_name' => 'menus.index',
            'permission_name' => 'menu.menus.manage',
            'sort_order' => 2,
        ]);

        Menu::create([
            'parent_id' => $manajemen->id,
            'label' => 'Manajemen pengguna',
            'icon' => 'mdi-account-supervisor-outline',
            'route_name' => 'users.index',
            'permission_name' => 'menu.users.manage',
            'sort_order' => 3,
        ]);

        Menu::create([
            'parent_id' => $manajemen->id,
            'label' => 'Peran',
            'icon' => 'mdi-shield-account-outline',
            'route_name' => 'roles.index',
            'permission_name' => 'menu.roles.manage',
            'sort_order' => 4,
        ]);

        $pengaturan = Menu::create([
            'parent_id' => null,
            'label' => 'Pengaturan',
            'icon' => 'mdi-cog-outline',
            'route_name' => null,
            'permission_name' => 'menu.group.pengaturan',
            'sort_order' => 30,
        ]);

        Menu::create([
            'parent_id' => $pengaturan->id,
            'label' => 'Konfigurasi Global',
            'icon' => 'mdi-tune-variant',
            'route_name' => 'settings.index',
            'permission_name' => 'settings.global.manage',
            'sort_order' => 1,
        ]);
    }
}
