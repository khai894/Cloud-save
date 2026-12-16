<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminEmail = (string) config('crown_of_ash.admin_email', 'admin@crownofash.local');
        $adminPassword = (string) config('crown_of_ash.admin_password', 'admin123456');

        $admin = User::firstOrNew(['email' => $adminEmail]);
        $admin->name = 'Crown of Ash Admin';
        if (! $admin->exists) {
            $admin->password = Hash::make($adminPassword);
        }
        $admin->is_admin = true;
        $admin->role = 'admin';
        $admin->save();

        User::firstOrCreate(
            ['email' => 'player@test.com'],
            ['name' => 'Aurelia Heir', 'password' => Hash::make('123456')]
        );
    }
}
