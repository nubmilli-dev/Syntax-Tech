<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(15);
        return view('admin.content.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.content.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_position' => 'nullable|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        $testimonial = new Testimonial($validated);
        $testimonial->is_featured = $request->has('is_featured');
        
        if ($request->hasFile('avatar')) {
            $testimonial->avatar_path = $request->file('avatar')->store('testimonials', 'public');
        }
        
        $testimonial->save();

        return redirect()->route('admin.content.testimonials.index')->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.content.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_position' => 'nullable|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        $testimonial->fill($validated);
        $testimonial->is_featured = $request->has('is_featured');
        
        if ($request->hasFile('avatar')) {
            $testimonial->avatar_path = $request->file('avatar')->store('testimonials', 'public');
        }
        
        $testimonial->save();

        return redirect()->route('admin.content.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.content.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
