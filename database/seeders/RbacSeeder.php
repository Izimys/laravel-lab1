<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $createPost = Permission::findOrCreate('createPost', 'web');
        $updatePost = Permission::findOrCreate('updatePost', 'web');
        $updateOwnPost = Permission::findOrCreate('updateOwnPost', 'web');

        $createRoom = Permission::findOrCreate('createRoom', 'web');
        $updateRoom = Permission::findOrCreate('updateRoom', 'web');
        $deleteRoom = Permission::findOrCreate('deleteRoom', 'web');

        $createBooking = Permission::findOrCreate('createBooking', 'web');
        $manageOwnBooking = Permission::findOrCreate('manageOwnBooking', 'web');
        $manageAllBookings = Permission::findOrCreate('manageAllBookings', 'web');

        $viewStats = Permission::findOrCreate('viewStats', 'web');

        $author = Role::findOrCreate('author', 'web');
        $author->syncPermissions([
            $createPost,
            $updateOwnPost,
        ]);

        $client = Role::findOrCreate('client', 'web');
        $client->syncPermissions([
            $createBooking,
            $manageOwnBooking,
        ]);

        $manager = Role::findOrCreate('manager', 'web');
        $manager->syncPermissions([
            $createRoom,
            $updateRoom,
            $createBooking,
            $manageAllBookings,
        ]);

        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions([
            $createPost,
            $updatePost,
            $updateOwnPost,
            $createRoom,
            $updateRoom,
            $deleteRoom,
            $createBooking,
            $manageOwnBooking,
            $manageAllBookings,
            $viewStats,
        ]);

        $clientUser = User::firstOrCreate(
            ['email' => 'client.hotel@example.test'],
            [
                'name' => 'Тарас Клієнт',
                'password' => 'Lab9-Temporary!',
            ]
        );
        $clientUser->syncRoles(['client']);

        $managerUser = User::firstOrCreate(
            ['email' => 'manager.hotel@example.test'],
            [
                'name' => 'Ірина Менеджер',
                'password' => 'Lab9-Temporary!',
            ]
        );
        $managerUser->syncRoles(['manager']);
    }
}
