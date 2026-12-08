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
        $email = env('ADMIN_SEED_EMAIL', 'admin@bongotanbo.com');
        $password = env('ADMIN_SEED_PASSWORD');

        if (! $password) {
            if (app()->environment('production')) {
                throw new RuntimeException('ADMIN_SEED_PASSWORD must be set before seeding the admin account in production.');
            }
            $password = 'password';
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = 'Bongo Tanbo Admin';
        $user->password = Hash::make($password);
        $user->role = 'admin';
        $user->email_verified_at = $user->email_verified_at ?? now();
        $user->save();
    }
}
