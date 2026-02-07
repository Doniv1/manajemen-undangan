<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::where('id', 1)->update(['role' => 'admin']);
        $this->command->info('User ID 1 set to admin role.');
    }
}
