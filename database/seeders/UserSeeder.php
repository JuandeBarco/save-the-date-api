<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'Super Admin';
        $user->email = 'super-admin@email.com';
        $user->password = Hash::make('qwerty123');
        $user->save();
        $user->assignRole(Role::where('name', RoleEnum::SUPER_ADMIN->value)->first());
    }
}
