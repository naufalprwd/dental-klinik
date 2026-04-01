<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $items = Inventory::latest()->paginate(10);
        return view('inventory.index', compact('items'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'supplier' => 'required|string|max:255',
            'expiration_date' => 'required|date',
        ]);

        // Ensure unit_price is stored as numeric value
        $validated['unit_price'] = floatval(str_replace(['.', ','], '', $validated['unit_price']));

        Inventory::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Item inventaris berhasil ditambahkan');
    }

    public function show($id)
    {
        $inventory = Inventory::findOrFail($id);
        return view('inventory.show', compact('inventory'));
    }

    public function edit($id)
    {
        $inventory = Inventory::findOrFail($id);
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, $id)
    {
        $inventory = Inventory::findOrFail($id);

        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'supplier' => 'required|string|max:255',
            'expiration_date' => 'required|date',
        ]);

        // Ensure unit_price is stored as numeric value
        $validated['unit_price'] = floatval(str_replace(['.', ','], '', $validated['unit_price']));

        $inventory->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Item inventaris berhasil diperbarui');
    }

    public function destroy($id)
    {
        $inventory = Inventory::findOrFail($id);
        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Item inventaris berhasil dihapus');
    }
}