<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $portfolioProjects = PortfolioProject::where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();
            
        $testimonials = Testimonial::where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.home', compact('portfolioProjects', 'testimonials'));
    }
}
