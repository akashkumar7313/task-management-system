<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Akash Kumar',
            'email' => 'akash@singsys.com',
            'password' => bcrypt('password'),
        ]);

        $titles = [
            'Complete project proposal for Q3',
            'Fix login page responsive bug',
            'Update user documentation for v2',
            'Design new admin dashboard layout',
            'Run database migration for new module',
            'Implement email notification system',
            'Refactor authentication middleware',
            'Create unit tests for Task model',
            'Optimize database queries for reports',
            'Build REST API endpoints for tasks',
            'Add dark mode toggle to settings',
            'Fix pagination on task list page',
            'Update profile picture upload feature',
            'Implement task search by date range',
            'Create export to CSV functionality',
            'Add task priority color indicators',
            'Fix session timeout handling',
            'Improve form validation error messages',
            'Set up CI/CD pipeline for deployment',
            'Review and merge pull request #42',
            'Update composer dependencies to latest',
            'Create database backup script',
            'Implement rate limiting on API',
            'Add sorting by due date on task list',
            'Fix notification bell dropdown issue',
            'Refactor blade components for reuse',
            'Optimize images for faster loading',
            'Add activity log for task changes',
            'Implement task assignment to users',
            'Build real-time notifications with Pusher',
            'Update privacy policy page',
            'Fix cross-browser compatibility issues',
            'Add loading skeletons to dashboard',
            'Implement drag and drop task sorting',
            'Create email templates for reminders',
            'Fix SQL injection vulnerability scan',
            'Add two-factor authentication option',
            'Build weekly report generation feature',
            'Update footer links and copyright',
            'Fix memory leak in queue worker',
            'Implement caching for task list API',
            'Add tooltips to all action buttons',
            'Create onboarding tutorial for new users',
            'Fix timezone handling in task dates',
            'Add keyboard shortcuts for power users',
        ];

        $priorities = ['Low', 'Medium', 'High'];
        $statuses = ['Pending', 'Completed'];

        foreach ($titles as $i => $title) {
            Task::create([
                'user_id' => $user->id,
                'title' => $title,
                'description' => fake()->paragraph(random_int(2, 5)),
                'due_date' => fake()->dateTimeBetween('-10 days', '+30 days')->format('Y-m-d'),
                'priority' => $priorities[array_rand($priorities)],
                'status' => $i < 15 ? 'Completed' : $statuses[array_rand($statuses)],
                'created_at' => fake()->dateTimeBetween('-3 months', 'now'),
            ]);
        }

        Task::factory(10)->create([
            'user_id' => User::where('email', 'akash@singsys.com')->first()->id,
        ]);
    }
}
