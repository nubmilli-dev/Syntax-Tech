<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProject;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = PortfolioProject::latest()->paginate(15);
        return view('admin.content.portfolio.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.content.portfolio.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
            'service_category' => 'required|string|in:printing,training,software',
            'description' => 'required|string',
        ]);

        $project = new PortfolioProject($validated);
        $project->is_featured = $request->has('is_featured');
        
        if ($request->hasFile('image')) {
            $project->image_path = $request->file('image')->store('portfolio', 'public');
        }
        
        $project->save();

        return redirect()->route('admin.content.portfolio.index')->with('success', 'Project created successfully.');
    }

    public function edit(PortfolioProject $portfolio)
    {
        return view('admin.content.portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, PortfolioProject $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
            'service_category' => 'required|string|in:printing,training,software',
            'description' => 'required|string',
        ]);

        $portfolio->fill($validated);
        $portfolio->is_featured = $request->has('is_featured');
        
        if ($request->hasFile('image')) {
            $portfolio->image_path = $request->file('image')->store('portfolio', 'public');
        }
        
        $portfolio->save();

        return redirect()->route('admin.content.portfolio.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(PortfolioProject $portfolio)
    {
        $portfolio->delete();
        return redirect()->route('admin.content.portfolio.index')->with('success', 'Project deleted successfully.');
    }
}
