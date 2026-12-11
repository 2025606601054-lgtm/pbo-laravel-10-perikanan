<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@tambak.test'], [
            'name' => 'Gustave Dewangga',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        User::updateOrCreate(['email' => 'operator@tambak.test'], [
            'name' => 'Operator Tambak',
            'password' => 'password',
            'role' => User::ROLE_OPERATOR,
        ]);
    }
}
