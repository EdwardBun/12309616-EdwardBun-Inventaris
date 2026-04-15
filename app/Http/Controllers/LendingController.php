<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Lending;
use App\Models\LendingDetail;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Exports\LendingExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;



class LendingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'desc');
        $search = $request->get('search');

        $lendings = Lending::with('details.item')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('details.item', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('lending_date', $sort)
            ->get();

        return view('lendings.lending', compact('lendings', 'sort', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::all();
        return view('lendings.create-lending', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'borrower_name' => 'required',
            'item_id' => 'required|array',
            'item_id.*' => 'exists:items,id',
            'quantity' => 'required|array',
            'quantity.*' => 'integer|min:1'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $groupedItems = [];

                foreach ($request->item_id as $i => $itemId) {
                    $qty = $request->quantity[$i];

                    if (isset($groupedItems[$itemId])) {
                        $groupedItems[$itemId] += $qty;
                    } else {
                        $groupedItems[$itemId] = $qty;
                    }
                }

                foreach ($groupedItems as $itemId => $qty) {
                    $item = Item::findOrFail($itemId);

                    if ($qty > $item->available) {
                        throw new \Exception('Stok tidak cukup untuk ' . $item->name);
                    }
                }

                $lending = Lending::create([
                    'user_id' => Auth::id(),
                    'borrower_name' => $request->borrower_name,
                    'notes' => $request->notes,
                    'lending_date' => now(),
                    'created_by' => Auth::id()
                ]);
                
                foreach ($groupedItems as $itemId => $qty) {

                    $item = Item::findOrFail($itemId);

                    LendingDetail::create([
                        'lending_id' => $lending->id,
                        'item_id' => $itemId,
                        'quantity' => $qty
                    ]);

                    $item->decrement('available', $qty);
                }
            });

            return redirect('/lendings')->with('success', 'Lending berhasil dibuat');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Lending $lending)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lending $lending)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lending $lending)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lending = Lending::with('details.item')->findOrFail($id);

        if (!$lending->return_date) {
            foreach ($lending->details as $detail) {
                $item = $detail->item;

                $item->update([
                    'available' => $item->available + $detail->quantity
                ]);
            }
        }

        $lending->details()->delete();
        $lending->delete();

        return back()->with('success', 'Lending berhasil dihapus');
    }

    public function return(Request $request, $id)
    {
        $lending = Lending::with('details.item')->findOrFail($id);

        if ($lending->return_date) {
            return back()->with('error', 'Barang sudah dikembalikan');
        }

        foreach ($lending->details as $detail) {
            $item = $detail->item;

            $returned = $request->returned[$detail->id] ?? 0;
            $repair   = $request->repair[$detail->id] ?? 0;
            $lost     = $request->lost[$detail->id] ?? 0;

            if (($returned + $repair + $lost) > $detail->quantity) {
                return back()
                    ->with('error', 'Jumlah melebihi total untuk ' . $item->name)
                    ->with('return_modal_id', $lending->id);
            }

            $item->increment('available', $returned);

            if ($repair > 0) {
                $item->increment('repair', $repair);
            }

            $detail->update([
                'returned' => $returned,
                'repair' => $repair,
                'lost' => $lost
            ]);
        }

        if (!$request->signature) {
            return back()
                ->with('error', 'Tanda tangan wajib diisi!')
                ->with('return_modal_id', $lending->id);
        }

        $lending->update([
            'return_date' => now(),
            'returned_by' => Auth::id(),
            'signature' => $request->signature
        ]);

        return back()->with('success', 'Barang berhasil dikembalikan');
    }

    public function items()
    {
        $items = Item::with('category')
            ->withSum('lendingDetails as total_lending', 'quantity')
            ->get();

        return view('lendings.item', compact('items'));
    }

    public function export(Request $request)
    {
        $range = $request->get('range');

        $query = Lending::with('details.item', 'user');

        if ($range == 'today') {
            $query->whereDate('lending_date', Carbon::today());
        }

        if ($range == 'week') {
            $query->whereBetween('lending_date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
        }

        if ($range == 'month') {
            $query->whereMonth('lending_date', Carbon::now()->month)
                ->whereYear('lending_date', Carbon::now()->year);
        }

        $lendings = $query->get();

        return Excel::download(
            new LendingExport($lendings),
            "lendings-$range.xlsx"
        );
    }
}