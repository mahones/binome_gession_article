<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\category\StoreCategoryRequest;
use App\Http\Requests\category\UpdateCategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderByDesc('created_at')->get();
        return view('public.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('public.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $user = auth()->user();
        $request->merge(['user_id' => $user->id]);
        Category::create($request->validated());
        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('public.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $user = auth()->user();
        if ($category->user_id !== $user->id) {
            return redirect()->route('categories.index')->with('error', 'You are not the owner of this category.');
        }
        return view('public.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $user = auth()->user();
        if ($category->user_id !== $user->id) {
            return redirect()->route('categories.index')->with('error', 'You are not the owner of this category.');
        }
        $category->update($request->validated());
        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $user = auth()->user();
        if ($category->user_id !== $user->id) {
            return redirect()->route('categories.index')->with('error', 'You are not the owner of this category.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
