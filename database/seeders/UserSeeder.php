<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@pkbm.test',
                'password' => 'password123',
                'role' => 'admin',
            ],
            [
                'name' => 'Guru Contoh',
                'username' => 'guru1',
                'email' => 'guru1@pkbm.test',
                'password' => 'password123',
                'role' => 'guru',
            ],
            [
                'name' => 'Siswa Contoh',
                'username' => 'siswa1',
                'email' => 'siswa1@pkbm.test',
                'password' => 'password123',
                'role' => 'siswa',
            ],
        ];

        foreach ($accounts as $account) {
            $role = Role::where('name', $account['role'])->first();

            User::firstOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => $account['password'],
                    'role_id' => $role->id,
                ]
            );
        }
    }
}
