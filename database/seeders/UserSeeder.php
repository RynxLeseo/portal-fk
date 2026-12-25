<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('SEED_ADMIN_EMAIL');
        $adminPassword = env('SEED_ADMIN_PASSWORD');
        $editorEmail = env('SEED_EDITOR_EMAIL');
        $editorPassword = env('SEED_EDITOR_PASSWORD');

        if (! $adminEmail || ! $adminPassword || ! $editorEmail || ! $editorPassword) {
            throw new \RuntimeException(
                'Isi SEED_ADMIN_EMAIL, SEED_ADMIN_PASSWORD, SEED_EDITOR_EMAIL, dan SEED_EDITOR_PASSWORD di .env sebelum menjalankan seeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => env('SEED_ADMIN_NAME', 'Admin Fakultas Kedokteran'),
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => env('SEED_EDITOR_NAME', 'Editor Fakultas Kedokteran'),
                'password' => Hash::make($editorPassword),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
