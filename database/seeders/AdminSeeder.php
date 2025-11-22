<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        Admin::updateOrCreate(
            ['email' => 'admin@medlink.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@medlink.com',
                'password' => Hash::make('Admin@123'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ Super Admin created successfully!');
        $this->command->info('📧 Email: admin@medlink.com');
        $this->command->info('🔑 Password: Admin@123');
    }
}
