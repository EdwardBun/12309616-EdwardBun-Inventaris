<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::withCount([
            'lendingDetails as total_lending' => function ($q) {
                $q->whereHas('lending', function ($q2) {
                    $q2->whereNull('return_date'); 
                });
            }
        ])->get();

        return view('items.item', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('items.create-item', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required'
        ]);

        $exists = Item::where('name', $request->name)->exists() && Item::where('category_id', $request->category_id)->exists();

        if ($exists) {
            return redirect('/items/create')->with('error', 'Kategori tersebut sudah ada!');
        }

        Item::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'total' => $request->total,
            'available' => $request->total
        ]);

        return redirect('/items')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $items = Item::findOrFail($id);
        $categories = Category::all();
        return view('items.edit-item', compact('items', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required|integer|min:1'
        ]);

        $item = Item::findOrFail($id);

        $Repair = $item->repair;

        if ($request->repair) {
            $Repair += $request->repair;
        }

        $available = $request->total - $Repair;

        if ($available < 0) {
            return back()->with('error', 'Repair melebihi stok tersedia!');
        }

        $item->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'total' => $request->total,
            'available' => $available,
            'repair' => $Repair
        ]);

        return redirect('/items')->with('success', 'Barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect('/items')->with('success', 'Barang berhasil dihapus!');
    }

    public function lending($id)
    {
        $item = Item::with([
            'lendingDetails.lending.user'
        ])->findOrFail($id);

        $lendings = $item->lendingDetails
            ->map(function ($detail) {
                return $detail->lending;
            })
            ->unique('id'); 

        return view('items.lending', compact('item', 'lendings'));
    }
}
