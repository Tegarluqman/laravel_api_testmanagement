<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProjectStatus;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // CREATE DEFAULT USER
        // =========================
        User::create([
            'username' => 'admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
        ]);

        // =========================
        // PROJECT STATUSES
        // =========================
        foreach ([
            'Draft',
            'In Progress',
            'Review',
            'Complete',
        ] as $index => $name) {
            ProjectStatus::create([
                'name' => $name,
                'order' => $index + 1,
            ]);
        }
    }
}
