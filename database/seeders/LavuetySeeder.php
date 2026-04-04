<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\GlobalConfigSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class LavuetySeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'menu.group.dashboard',
            'menu.group.management',
            'menu.group.settings',
            'menu.dashboard.view',
            'menu.profile.view',
            'menu.menus.manage',
            'menu.users.manage',
            'menu.roles.manage',
            'settings.global.manage',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $roleSuper = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $roleSuper->syncPermissions(Permission::all());

        $roleMod = Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'web']);
        $roleMod->syncPermissions([
            'menu.group.dashboard',
            'menu.group.management',
            'menu.dashboard.view',
            'menu.profile.view',
        ]);

        $roleMember = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
        $roleMember->syncPermissions([
            'menu.group.dashboard',
            'menu.group.management',
            'menu.dashboard.view',
            'menu.profile.view',
        ]);

        $this->call(MenuSeeder::class);
        $this->call(GlobalConfigSeeder::class);

        $makeUser = function (string $name, string $email, string $role, array $extraPermissions = []) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'theme' => 'light',
                ]
            );
            $user->markEmailAsVerified();
            $user->syncRoles([$role]);
            foreach ($extraPermissions as $perm) {
                $user->givePermissionTo($perm);
            }
            $user->save();

            return $user;
        };

        $makeUser('Super Admin', 'admin@lavuety.test', 'super_admin');
        $makeUser('Moderator', 'mod@lavuety.test', 'moderator');
        $makeUser('Member', 'member@lavuety.test', 'member');
        $makeUser('Power Member', 'power@lavuety.test', 'member', ['menu.menus.manage']);
    }
}
