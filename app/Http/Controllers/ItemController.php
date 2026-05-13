<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    // Menampilkan halaman utama (Katalog Barang)
    public function index()
    {
        // Hanya menampilkan barang yang statusnya 'available' (Tersedia)
        $items = Item::with('category', 'owner')->where('status', 'available')->get();
        return view('items.index', compact('items'));
    }

    // Menampilkan detail satu barang sebelum disewa
    public function show($id)
    {
        $item = Item::with('category', 'owner')->findOrFail($id);
        return view('items.show', compact('item'));
    }

    // Menampilkan form tambah barang (Khusus User yang login)
    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    // Menyimpan barang baru ke database
    public function store(Request $request)
    {
        // VALIDASI: Syarat wajib dari dosen!
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_per_day' => 'required|numeric|min:1000',
            'description' => 'required|string',
        ]);

        Item::create([
            'user_id' => Auth::id(), // Mengambil ID user yang sedang login
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price_per_day' => $request->price_per_day,
            'description' => $request->description,
            'status' => 'available',
        ]);

        return redirect()->route('dashboard')->with('success', 'Barang hobi berhasil ditambahkan!');
    }
}