<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = Str::random(8);

        Admin::updateOrCreate(
            ['login_id' => 'admin'],
            [
                'name' => 'admin',
                'password' => $password,
            ],
        );

        $this->command->info('Admin Login ID: admin');
        $this->command->info('Admin Password: '.$password);
    }
}
