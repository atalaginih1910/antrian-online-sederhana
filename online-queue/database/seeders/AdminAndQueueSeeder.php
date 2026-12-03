<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Queue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndQueueSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Atalagi',
                'password' => Hash::make('123456789'),
            ]
        );

        $today = now()->toDateString();

        $queues = [
            [
                'queue_number' => 'A-001',
                'status' => 'completed',
                'admin_id' => $admin->id,
                'called_at' => now()->subMinutes(30),
                'completed_at' => now()->subMinutes(20),
            ],
            [
                'queue_number' => 'A-002',
                'status' => 'completed',
                'admin_id' => $admin->id,
                'called_at' => now()->subMinutes(20),
                'completed_at' => now()->subMinutes(10),
            ],
            [
                'queue_number' => 'A-003',
                'status' => 'serving',
                'admin_id' => $admin->id,
                'called_at' => now()->subMinutes(5),
                'completed_at' => null,
            ],
            [
                'queue_number' => 'A-004',
                'status' => 'waiting',
                'admin_id' => null,
                'called_at' => null,
                'completed_at' => null,
            ],
            [
                'queue_number' => 'A-005',
                'status' => 'waiting',
                'admin_id' => null,
                'called_at' => null,
                'completed_at' => null,
            ],
            [
                'queue_number' => 'A-006',
                'status' => 'waiting',
                'admin_id' => null,
                'called_at' => null,
                'completed_at' => null,
            ],
        ];

        foreach ($queues as $item) {
            Queue::updateOrCreate(
                [
                    'queue_date' => $today,
                    'queue_number' => $item['queue_number'],
                ],
                [
                    'status' => $item['status'],
                    'admin_id' => $item['admin_id'],
                    'called_at' => $item['called_at'],
                    'completed_at' => $item['completed_at'],
                ]
            );
        }
    }
}