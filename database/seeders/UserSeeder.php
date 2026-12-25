<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('portal.admin');
        $editor = config('portal.editor');

        $admin['email'] = isset($admin['email']) ? strtolower(trim((string) $admin['email'])) : null;
        $editor['email'] = isset($editor['email']) ? strtolower(trim((string) $editor['email'])) : null;

        if (empty($admin['email']) || empty($admin['password']) || empty($editor['email']) || empty($editor['password'])) {
            throw new \RuntimeException(
                'Isi SEED_ADMIN_EMAIL, SEED_ADMIN_PASSWORD, SEED_EDITOR_EMAIL, dan SEED_EDITOR_PASSWORD di .env sebelum menjalankan seeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $admin['email']],
            [
                'name' => $admin['name'],
                'password' => Hash::make($admin['password']),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => $editor['email']],
            [
                'name' => $editor['name'],
                'password' => Hash::make($editor['password']),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
