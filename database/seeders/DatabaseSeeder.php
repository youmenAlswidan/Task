<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Issue;
use App\Models\Comment;
use App\Models\Label;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {        

      

        $users = User::factory()->count(5)->create();
        $projects = Project::factory()->count(2)->create();
        $labels = Label::factory()->count(5)->create();

        foreach ($projects as $project) {
            $issues = Issue::factory()
                ->count(5)
                ->state(fn () => [
                    'project_id' => $project->id,
                    'creator_id' => $users->random()->id,
                    'assignee_id' => $users->random()->id,
                ])
                ->create();

            foreach ($issues as $issue) {
                Comment::factory()
                    ->count(3)
                    ->state(fn () => [
                        'issue_id' => $issue->id,
                        'user_id' => $users->random()->id,
                    ])
                    ->create();

                

                $issue->labels()->attach(
                    $labels->random(rand(1, 3))->pluck('id')->toArray()
                );
            }
        }
    
    }
}
