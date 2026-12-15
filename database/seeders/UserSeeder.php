<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin',
            'avatar' => config('app.ui_avatar').'Admin',
            'email' => 'admin@admin.com',
        ]);
    }
}
