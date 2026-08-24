<?php

namespace Database\Seeders;

use App\Models\TrainingBatch;
use App\Models\TrainingCourse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'title' => 'Graphic Design Fundamentals',
                'description' => 'Master Adobe Photoshop and Illustrator. Learn the principles of typography, color theory, and layout design for print and digital media.',
                'syllabus' => "Adobe Photoshop Essentials\nVector Graphics with Illustrator\nPrint Preparation & Exporting",
                'duration' => '6 Weeks',
            ],
            [
                'title' => 'Modern Web Development',
                'description' => 'A comprehensive bootcamp covering HTML, CSS, JavaScript, and introductory backend concepts to build responsive websites.',
                'syllabus' => "HTML5 & CSS3 Masterclass\nJavaScript Fundamentals\nIntroduction to PHP & Laravel\nResponsive Design with Tailwind",
                'duration' => '3 Months',
            ],
            [
                'title' => 'Digital Marketing & SEO',
                'description' => 'Learn how to reach your audience effectively. Covers social media strategy, content marketing, and foundational search engine optimization.',
                'syllabus' => "Social Media Management\nContent Strategy\nSEO Basics\nAnalytics and Reporting",
                'duration' => '4 Weeks',
            ],
        ];

        foreach ($courses as $courseData) {
            $course = TrainingCourse::create([
                'title' => $courseData['title'],
                'slug' => Str::slug($courseData['title']),
                'description' => $courseData['description'],
                'syllabus' => $courseData['syllabus'],
                'duration' => $courseData['duration'],
                'is_active' => true,
            ]);

            // Create upcoming batches for each course
            TrainingBatch::create([
                'training_course_id' => $course->id,
                'name' => 'Morning Batch - ' . now()->addDays(15)->format('M Y'),
                'start_date' => now()->addDays(15),
                'schedule' => 'Mon/Wed/Fri - 9:00 AM to 12:00 PM',
                'status' => 'upcoming',
            ]);

            TrainingBatch::create([
                'training_course_id' => $course->id,
                'name' => 'Weekend Batch - ' . now()->addDays(20)->format('M Y'),
                'start_date' => now()->addDays(20),
                'schedule' => 'Saturday & Sunday - 10:00 AM to 2:00 PM',
                'status' => 'upcoming',
            ]);
        }
    }
}
