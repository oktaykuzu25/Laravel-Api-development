<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Http\Resources\ItemTesuource;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 5);
        $items = Item::paginate($perPage);
        return ItemTesuource::collection($items);
    }
    public function show($id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        return response()->json($item);
    }
    public function store(Request $request)
    {
        $data = $request->only(['name', 'qty', 'price', 'color', 'weight']);
        $item = Item::create($data);
        return response()->json($item, 201);
    }
    public function update(Request $request, $id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        $data = $request->only(['name', 'qty', 'price', 'color', 'weight']);
        $item->update($data);
        return response()->json($item);
    }
    public function destroy($id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        $item->delete();
        return response()->json(['message' => 'Item deleted']);
    }
}
