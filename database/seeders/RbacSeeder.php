<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $names = [
            'createPlayer',
            'updateOwnPlayer',
            'updatePlayer',
            'deletePlayer',
            'manageTournaments',
            'manageNews',
            'viewStats',
            'manageUsers',
        ];

        $p = [];
        foreach ($names as $n) {
            $p[$n] = Permission::findOrCreate($n, 'web');
        }

        Role::findOrCreate('player', 'web')->syncPermissions([
            $p['createPlayer'], $p['updateOwnPlayer'],
        ]);

        Role::findOrCreate('coach', 'web')->syncPermissions([
            $p['createPlayer'], $p['updateOwnPlayer'], $p['updatePlayer'],
            $p['manageTournaments'], $p['manageNews'],
        ]);

        Role::findOrCreate('admin', 'web')->syncPermissions(array_values($p));
    }
}
