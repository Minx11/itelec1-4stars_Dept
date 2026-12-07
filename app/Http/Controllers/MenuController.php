<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id')->get();

        // Only accept category ids that really exist.
        $selected = array_values(array_intersect(
            array_map('intval', (array) $request->query('categories', [])),
            $categories->pluck('id')->all()
        ));
        $search = trim((string) $request->query('q', ''));

        $items = MenuItem::with('category')
            ->where('is_available', true)
            ->when($selected, fn ($q) => $q->whereIn('category_id', $selected))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        // Each chip links to this page with that category toggled on/off.
        $chips = $categories->map(function ($category) use ($selected, $search) {
            $active = in_array($category->id, $selected, true);
            $next = $active
                ? array_values(array_diff($selected, [$category->id]))
                : array_merge($selected, [$category->id]);

            return [
                'label'  => $category->name,
                'active' => $active,
                'url'    => route('menu', array_filter(['categories' => $next, 'q' => $search])),
            ];
        });

        return view('menu', compact('items', 'chips', 'selected', 'search'));
    }
}
