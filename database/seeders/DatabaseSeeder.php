<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = 'admin@masjidalIkhlas.com';

        User::firstOrCreate(
            ['email' => $email],
            [
                'name'              => 'Admin',
                'email'             => $email,
                'password'          => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin account ready: ' . $email);
        $this->command->info('📧 Email: admin@masjidalIkhlas.com');
        $this->command->info('🔑 Password: admin123');
    }
}
