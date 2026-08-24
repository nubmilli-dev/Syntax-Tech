<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\Insight;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InsightController extends Controller
{
    public function index()
    {
        $insights = Insight::latest()->paginate(15);
        return view('admin.content.insights.index', compact('insights'));
    }

    public function create()
    {
        return view('admin.content.insights.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'required|string',
        ]);

        $insight = new Insight($validated);
        $insight->slug = Str::slug($request->title);
        $insight->is_published = $request->has('is_published');
        
        if ($request->hasFile('cover_image')) {
            $insight->cover_image_path = $request->file('cover_image')->store('insights', 'public');
        }
        
        $insight->save();

        return redirect()->route('admin.content.insights.index')->with('success', 'Insight created successfully.');
    }

    public function edit(Insight $insight)
    {
        return view('admin.content.insights.edit', compact('insight'));
    }

    public function update(Request $request, Insight $insight)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'required|string',
        ]);

        $insight->fill($validated);
        $insight->is_published = $request->has('is_published');
        
        if ($request->hasFile('cover_image')) {
            $insight->cover_image_path = $request->file('cover_image')->store('insights', 'public');
        }
        
        $insight->save();

        return redirect()->route('admin.content.insights.index')->with('success', 'Insight updated successfully.');
    }

    public function destroy(Insight $insight)
    {
        $insight->delete();
        return redirect()->route('admin.content.insights.index')->with('success', 'Insight deleted successfully.');
    }
}
