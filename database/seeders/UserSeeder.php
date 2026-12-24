<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAccount('ADMIN');
        $this->seedAccount('EDITOR');
    }

    private function seedAccount(string $prefix): void
    {
        $name = env($prefix.'_NAME');
        $email = env($prefix.'_EMAIL');
        $password = env($prefix.'_PASSWORD');

        $missing = [];
        foreach (['NAME', 'EMAIL', 'PASSWORD'] as $key) {
            $value = env($prefix.'_'.$key);
            if (! is_string($value) || trim($value) === '') {
                $missing[] = $prefix.'_'.$key;
            }
        }

        if ($missing !== []) {
            throw new RuntimeException(
                'Seeder akun gagal: variabel env berikut wajib diisi: '.implode(', ', $missing)
            );
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'role' => strtolower($prefix),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
