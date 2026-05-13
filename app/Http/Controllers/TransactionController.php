<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function create($item_id)
    {
        $item = Item::findOrFail($item_id);
        if ($item->user_id == Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menyewa barangmu sendiri!');
        }
        return view('transactions.create', compact('item'));
    }

    public function processRent($item_id)
    {
        $item = Item::findOrFail($item_id);
        if ($item->status !== 'available') {
            return back()->with('error', 'Barang ini sedang tidak tersedia.');
        }
        Transaction::create([
            'user_id'     => Auth::id(),
            'item_id'     => $item->id,
            'start_date'  => now(),
            'end_date'    => now()->addDays(1),
            'total_price' => $item->price_per_day,
            'status'      => 'success', 
        ]);
        $item->update(['status' => 'rented']);
        return redirect()->route('items.index')->with('success', 'Berhasil menyewa ' . $item->name . '! Cek riwayat di Dashboard.');
    }

    public function store(Request $request, $item_id)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
        ]);
        $item = Item::findOrFail($item_id);
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $days = $start->diffInDays($end) ?: 1; 
        $total_price = $days * $item->price_per_day;
        Transaction::create([
            'user_id'     => Auth::id(),
            'item_id'     => $item->id,
            'start_date'  => $start,
            'end_date'    => $end,
            'total_price' => $total_price,
            'status'      => 'success',
        ]);
        $item->update(['status' => 'rented']);
        return redirect()->route('items.index')->with('success', 'Penyewaan berhasil diproses!');
    }

    public function history()
    {
        $transactions = Transaction::with('item')->where('user_id', Auth::id())->latest()->get();
        return view('transactions.history', compact('transactions'));
    }

    // 📌 FUNGSI BARU: PENGEMBALIAN BARANG
    public function returnItem($id)
    {
        $transaction = Transaction::findOrFail($id);
        // Ubah status transaksi jadi returned
        $transaction->update(['status' => 'returned']);
        // Ubah status barang jadi available kembali
        $transaction->item->update(['status' => 'available']);
        return back()->with('success', 'Barang berhasil dikembalikan! Terima kasih.');
    }
}