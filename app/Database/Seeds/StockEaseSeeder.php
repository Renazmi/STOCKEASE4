<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class StockEaseSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Insert default admin account (password: admin123)
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $db->table('users')->insert([
            'username' => 'admin',
            'password' => $adminPassword,
            'email' => 'admin@stockease.com',
            'role' => 'admin',
            'status' => 'active',
            'created_at' => Time::now(),
            'updated_at' => Time::now(),
        ]);

        // Insert default user account (password: user123)
        $userPassword = password_hash('user123', PASSWORD_DEFAULT);
        $db->table('users')->insert([
            'username' => 'user',
            'password' => $userPassword,
            'email' => 'user@enriventory.com',
            'role' => 'user',
            'status' => 'active',
            'created_at' => Time::now(),
            'updated_at' => Time::now(),
        ]);
    }
}

