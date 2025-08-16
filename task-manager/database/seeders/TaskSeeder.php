<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            [
                'name' => 'Buy groceries',
                'description' => 'Milk, Bread, Eggs, Fruits',
                'completed' => false,
            ],
            [
                'name' => 'Complete Laravel project',
                'description' => 'Finish CRUD and search functionality',
                'completed' => false,
            ],
            [
                'name' => 'Read a book',
                'description' => 'Continue reading "Atomic Habits"',
                'completed' => true,
            ],
            [
                'name' => 'Clean the house',
                'description' => 'Vacuum, dust, and mop the floors',
                'completed' => false,
            ],
            [
                'name' => 'Go to the gym',
                'description' => 'Leg day workout at 6 PM',
                'completed' => true,
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}


