<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $items = MenuItem::with('category')->orderBy('name')->get();

        return view('admin.menu_items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menu_items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $validated['is_available'] = $request->boolean('is_available');

        MenuItem::create($validated);

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item added.');
    }

    public function edit(MenuItem $menuItem)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menu_items.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $validated['is_available'] = $request->boolean('is_available');

        $menuItem->update($validated);

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem)
    {
        try {
            $menuItem->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.menu-items.index')
                ->with('error', 'This item is used in existing orders and cannot be deleted. Untick "Available" instead.');
        }

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item deleted.');
    }

    private function rules(): array
{
    return [
        'category_id' => 'required|exists:categories,id',
        'name'        => 'required|string|max:100',
        'price'       => 'required|numeric|min:0|max:9999.99',
    ];
}

    private function messages(): array
    {
        return [
            'category_id.required' => 'Please choose a category.',
            'name.required'        => 'Please enter the item name.',
            'price.required'       => 'Please enter the price.',
            'price.numeric'        => 'Price must be a number.',
        ];
    }
}
