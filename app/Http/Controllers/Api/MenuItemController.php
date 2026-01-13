<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    // GET /api/menu-items
    public function index(Request $request)
    {
        $query = MenuItem::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->boolean('vegetarian_only')) {
            $query->where('is_vegetarian', true);
        }

        if ($request->boolean('spicy_only')) {
            $query->where('is_spicy', true);
        }

        if ($request->boolean('available_only')) {
            $query->where('is_available', true);
        }

        $menuItems = $query->paginate(
            $request->get('limit', 10)
        );

        return response()->json($menuItems);
    }

    // GET /api/menu-items/{id}
    public function show($id)
    {
        $item = MenuItem::findOrFail($id);
        return response()->json($item);
    }

    // POST /api/menu-items (admin)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'preparation_time' => 'nullable|integer',
            'is_vegetarian' => 'boolean',
            'is_spicy' => 'boolean',
        ]);

        $item = MenuItem::create($data);

        return response()->json($item, 201);
    }

    // PUT /api/menu-items/{id} (admin)
    public function update(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);

        $item->update($request->all());

        return response()->json($item);
    }

    // DELETE /api/menu-items/{id} (admin)
    public function destroy($id)
    {
        $item = MenuItem::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
