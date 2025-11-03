<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $project = Project::create([
            'title' => 'Portfolio Website',
            'slug' => 'portfolio-website',
            'short_description' => 'Personal portfolio built with Nuxt + Laravel',
            'content' => 'Website portfolio full stack...',
            'cover_image' => 'projects/covers/portfolio-cover.png',
            'tech_stack' => json_encode(['Nuxt', 'Laravel', 'Tailwind', 'GSAP']),
            'project_url' => 'https://example.com',
        ]);

        ProjectImage::insert([
            ['project_id' => $project->id, 'image_path' => 'projects/screenshots/portfolio-1.png'],
            ['project_id' => $project->id, 'image_path' => 'projects/screenshots/portfolio-2.png'],
            ['project_id' => $project->id, 'image_path' => 'projects/screenshots/portfolio-3.png'],
        ]);
    }
}
