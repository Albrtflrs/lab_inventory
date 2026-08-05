<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $items = $query->latest()->get();
        $categories = Category::all();

        return Inertia::render('Items/Index', [
            'items' => $items,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return Inertia::render('Items/Create', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        // Auto-set status
        $validated['status'] = $validated['quantity'] <= 0 
            ? 'out_of_stock' 
            : ($validated['quantity'] <= $validated['low_stock_threshold'] ? 'low' : 'in_stock');

        $item = Item::create($validated);
        
        // 🔔 Trigger low stock notification if needed
        $item->notifyLowStock();

        return redirect()->route('items.index')->with('success', 'Item created successfully!');
    }

    public function show(Item $item)
    {
        return Inertia::render('Items/Show', [
            'item' => $item->load('category'),
        ]);
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return Inertia::render('Items/Edit', [
            'item' => $item,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        // Auto-update status
        $validated['status'] = $validated['quantity'] <= 0 
            ? 'out_of_stock' 
            : ($validated['quantity'] <= $validated['low_stock_threshold'] ? 'low' : 'in_stock');

        $item->update($validated);

        // 🔔 Trigger low stock notification if needed
        $item->notifyLowStock();

        return redirect()->route('items.index')->with('success', 'Item updated successfully!');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully!');
    }
}