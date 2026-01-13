<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $query = Table::query();

        if ($request->available_only) {
            $query->where('is_available', true);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        return response()->json(
            Table::create($request->all())
        );
    }

    public function update(Request $request, $id)
    {
        $table = Table::findOrFail($id);
        $table->update($request->all());
        return response()->json($table);
    }

    public function destroy($id)
    {
        Table::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
