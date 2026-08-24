<?php

namespace Database\Seeders;

use App\Models\Insight;
use App\Models\PortfolioProject;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Portfolio Projects
        $projects = [
            [
                'title' => 'Ethio Telecom Brand Activation',
                'client_name' => 'Ethio telecom',
                'service_category' => 'printing',
                'description' => 'High-volume production of marketing collateral including large-format banners, promotional flyers, and corporate signage for nationwide brand activation campaigns.',
                'is_featured' => true,
            ],
            [
                'title' => 'Enterprise Resource Management System',
                'client_name' => 'Ministry of Trade',
                'service_category' => 'software',
                'description' => 'A custom web-based application built with Laravel and React to streamline internal resource allocation and department communications securely.',
                'is_featured' => true,
            ],
            [
                'title' => 'Corporate IT Fundamentals Workshop',
                'client_name' => 'Commercial Bank of Ethiopia',
                'service_category' => 'training',
                'description' => 'A 4-week intensive training program delivered to 50+ staff members covering modern cybersecurity practices, office productivity suites, and basic networking.',
                'is_featured' => true,
            ],
            [
                'title' => 'Retail Packaging Re-design',
                'client_name' => 'Moyee Coffee',
                'service_category' => 'printing',
                'description' => 'Premium offset printing for eco-friendly coffee packaging bags, featuring custom die-cuts and foil stamping.',
                'is_featured' => false,
            ]
        ];

        foreach ($projects as $project) {
            PortfolioProject::create($project);
        }

        // 2. Seed Testimonials
        $testimonials = [
            [
                'client_name' => 'Abebe Bekele',
                'client_position' => 'Marketing Director',
                'client_company' => 'Ethio telecom',
                'content' => 'Syntax Technology delivered our promotional materials ahead of schedule. The print quality on the large-format banners was exceptional and truly elevated our campaign.',
                'is_featured' => true,
            ],
            [
                'client_name' => 'Sara Yohannes',
                'client_position' => 'Operations Manager',
                'client_company' => 'Addis Logistics',
                'content' => 'The custom software solution built by the Syntax team completely transformed how we track shipments. Their developers understood our complex requirements perfectly.',
                'is_featured' => true,
            ],
            [
                'client_name' => 'Dawit Tadesse',
                'client_position' => 'Recent Graduate',
                'client_company' => null,
                'content' => 'Taking the Web Development course at Syntax was the best decision for my career. The instructors are industry professionals who focus on real-world practical skills.',
                'is_featured' => true,
            ]
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }

        // 3. Seed Insights
        $insights = [
            [
                'title' => 'The Future of Digital Printing in Ethiopia',
                'category' => 'news',
                'excerpt' => 'How modern offset and digital printing technologies are helping local businesses stand out.',
                'content' => '<p>The landscape of advertising and branding in Ethiopia is evolving rapidly...</p><h2>Embracing Digital Precision</h2><p>With the introduction of high-fidelity CMYK digital presses, the turnaround time for corporate materials has dropped significantly.</p>',
                'is_published' => true,
            ],
            [
                'title' => 'Why Laravel is the Go-To Framework for Enterprise Web Apps',
                'category' => 'tutorial',
                'excerpt' => 'A deep dive into how Laravel provides robust security, scalable architecture, and rapid development cycles.',
                'content' => '<p>When building enterprise solutions, choosing the right framework is critical...</p><h2>Security First</h2><p>Laravel comes with built-in protection against SQL injection, CSRF, and XSS out of the box.</p>',
                'is_published' => true,
            ],
            [
                'title' => 'Case Study: Streamlining Logistics with Custom Software',
                'category' => 'case_study',
                'excerpt' => 'How we helped a local logistics company reduce manual data entry by 75%.',
                'content' => '<p><strong>The Challenge:</strong> Our client was relying on complex spreadsheets that were prone to human error...</p><p><strong>The Solution:</strong> A centralized web application featuring real-time tracking dashboards.</p>',
                'is_published' => false,
            ]
        ];

        foreach ($insights as $insight) {
            $insight['slug'] = Str::slug($insight['title']);
            Insight::create($insight);
        }
    }
}
