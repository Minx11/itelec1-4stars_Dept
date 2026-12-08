<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminMenuItemController extends Controller
{
    public function index(): View
    {
        $items = MenuItem::with('category')
            ->orderBy('name')
            ->get();

        return view('admin.menu_items.index', compact('items'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menu_items.create', [
            'categories' => $categories,
            'menuItem'   => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'category_id'  => ['required', 'exists:categories,id'],
            'price'        => ['required', 'numeric', 'min:0'],
            'is_available' => ['required', 'boolean'],
        ]);

        MenuItem::create($validated);

        return redirect()
            ->route('admin.menu-items.index')
            ->with('success', 'Menu item added.');
    }

    public function edit(MenuItem $menuItem): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menu_items.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'category_id'  => ['required', 'exists:categories,id'],
            'price'        => ['required', 'numeric', 'min:0'],
            'is_available' => ['required', 'boolean'],
        ]);

        $menuItem->update($validated);

        return redirect()
            ->route('admin.menu-items.index')
            ->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()
            ->route('admin.menu-items.index')
            ->with('success', 'Menu item deleted.');
    }
}
