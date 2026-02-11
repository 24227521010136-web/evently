<?php

namespace App\Http\Controllers;

use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str; 

class EventCategoryController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $EventCategories = EventCategory::all();
        return view('admin.eventCategory.index', compact('EventCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.eventCategory.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|unique:event_categories'
        ]);
        EventCategory::create([
            'name' =>$request->name,
            'slug' => Str::slug($request->name),
            'is_active' => 1
        ]);
        return redirect()->route('event-category.index')->with('success','Event Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $EventCategory = EventCategory::findOrFail($id);
        return view('admin.eventCategory.edit', compact('EventCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $EventCategory = EventCategory::findOrFail($id);
        $request->validate([
            'name' => 'required|unique:event_categories,name,'.$EventCategory->id
        ]);
        $EventCategory->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);
        return redirect()->route('event-category.index')->with('success','Event Category updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
            $EventCategory = EventCategory::findOrFail($id);
            $EventCategory->delete();
            return redirect()->route('event-category.index')->with('success','Event Category deleted successfully');
    }
}
