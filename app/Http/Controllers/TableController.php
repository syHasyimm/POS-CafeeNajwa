<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display a listing of tables
     */
    public function index()
    {
        $tables = Table::latest()->get();

        // Count by status
        $statusCounts = [
            'available' => Table::where('status', 'available')->count(),
            'occupied' => Table::where('status', 'occupied')->count(),
            'reserved' => Table::where('status', 'reserved')->count(),
        ];

        return view('tables.index', compact('tables', 'statusCounts'));
    }

    /**
     * Show the form for creating a new table
     */
    public function create()
    {
        return view('tables.create');
    }

    /**
     * Store a newly created table
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:50|unique:tables,number',
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'required|in:available,occupied,reserved',
        ]);

        Table::create($validated);

        return redirect()->route('tables.index')
            ->with('success', 'Meja berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified table
     */
    public function edit(Table $table)
    {
        return view('tables.edit', compact('table'));
    }

    /**
     * Update the specified table
     */
    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:50|unique:tables,number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'required|in:available,occupied,reserved',
        ]);

        $table->update($validated);

        return redirect()->route('tables.index')
            ->with('success', 'Meja berhasil diperbarui!');
    }

    /**
     * Remove the specified table
     */
    public function destroy(Table $table)
    {
        // Check if table has active orders
        if ($table->orders()->whereNotIn('status', ['completed', 'cancelled'])->exists()) {
            return back()->with('error', 'Meja tidak dapat dihapus karena masih memiliki pesanan aktif!');
        }

        $table->delete();

        return redirect()->route('tables.index')
            ->with('success', 'Meja berhasil dihapus!');
    }
}
