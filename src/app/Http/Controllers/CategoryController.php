<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class CategoryController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    // display all Categories
    public function list(): View
    {
        $items = Category::orderBy('name', 'asc')->get();

        return view(
            'category.list',
            [
                'title' => 'Categories',
                'items' => $items,
            ]
        );
    }

    // display new Category form
    public function create(): View
    {
        return view(
            'category.form',
            [
                'title' => 'Add new category',
                'category' => new Category(),
            ]
        );
    }

    // create new Category
    public function put(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = new Category();
        $category->name = $validatedData['name'];
        $category->save();

        return redirect('/categories');
    }

    // display Category editing form
    public function update(Category $category): View
    {
        return view(
            'category.form',
            [
                'title' => 'Edit category',
                'category' => $category,
            ]
        );
    }

    // update existing Category data
    public function patch(Category $category, Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->name = $validatedData['name'];
        $category->save();

        return redirect('/categories');
    }

    // delete Category
    public function delete(Category $category): RedirectResponse
    {
        // this is a good place to check if category has related Drink items and if so, prevent deletion
        $category->delete();

        return redirect('/categories');
    }
}