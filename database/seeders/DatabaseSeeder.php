<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Course;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $dataScience = Category::create([
            'name' => 'Data Science',
            'description' => 'Bidang ilmu yang mempelajari data dan algoritma.'
        ]);

        $networkSec = Category::create([
            'name' => 'Network Security',
            'description' => 'Bidang yang fokus pada keamanan jaringan komputer.'
        ]);

        Course::create([
            'category_id' => $dataScience->id,
            'title' => 'Introduction to Data Science',
            'content' => 'Materi dasar data science...',
            'author' => 'Author A',
            'date' => now()->toDateString(),
        ]);

        Course::create([
            'category_id' => $networkSec->id,
            'title' => 'Basic Network Security',
            'content' => 'Materi pengenalan keamanan jaringan...',
            'author' => 'Author B',
            'date' => now()->toDateString(),
        ]);
    }
}
