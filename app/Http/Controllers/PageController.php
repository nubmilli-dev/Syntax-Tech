<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use App\Models\PortfolioProject;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function portfolio()
    {
        $projects = PortfolioProject::orderBy('created_at', 'desc')->get();
        return view('pages.portfolio', compact('projects'));
    }

    public function insights()
    {
        $insights = Insight::where('is_published', true)->orderBy('created_at', 'desc')->paginate(12);
        return view('pages.insights.index', compact('insights'));
    }

    public function showInsight(Insight $insight)
    {
        if (!$insight->is_published) {
            abort(404);
        }
        
        return view('pages.insights.show', compact('insight'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }
}
