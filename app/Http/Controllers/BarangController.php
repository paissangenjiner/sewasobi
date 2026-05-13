<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    // 📌 Tampilkan daftar barang
    public function index()
    {
        // Jika Admin: Tampilkan semua barang
        if (Auth::user()->role === 'admin') {
            $barangs = Item::with('category')->latest()->get();
        } 
        // Jika Pemilik: Tampilkan barang miliknya saja
        else {
            $barangs = Item::where('user_id', Auth::id())
                ->with('category')
                ->latest()
                ->get();
        }

        return view('barang.tampil', compact('barangs'));
    }

    // 📌 Form tambah barang
    public function create()
    {
        $categories = Category::all();
        return view('barang.tambah', compact('categories'));
    }

    // 📌 Simpan barang + upload gambar
    public function store(Request $request)
    {
        // Fitur Validasi (Ketentuan 6)
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_per_day' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        // 📸 Upload gambar
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
        }

        Item::create([
            'user_id' => Auth::id(), // Otomatis mencatat id Pemilik yang sedang login
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price_per_day' => $request->price_per_day,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => 'available',
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    // 📌 Form edit
    public function edit($id)
    {
        $barang = Item::findOrFail($id);

        // 🔒 Pastikan hanya Admin atau Pemilik sah yang bisa edit
        if (Auth::user()->role !== 'admin' && $barang->user_id != Auth::id()) {
            abort(403, 'Akses Ditolak: Ini bukan barang milik Anda!');
        }

        $categories = Category::all();

        return view('barang.edit', compact('barang', 'categories'));
    }

    // 📌 Update barang + ganti gambar
    public function update(Request $request, $id)
    {
        $barang = Item::findOrFail($id);

        // 🔒 Pastikan hanya Admin atau Pemilik sah yang bisa update
        if (Auth::user()->role !== 'admin' && $barang->user_id != Auth::id()) {
            abort(403, 'Akses Ditolak: Ini bukan barang milik Anda!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_per_day' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $barang->image;

        // 📸 Jika upload gambar baru
        if ($request->hasFile('image')) {
            // ❌ Hapus gambar lama
            if ($barang->image) {
                Storage::disk('public')->delete($barang->image);
            }
            // ✅ Simpan gambar baru
            $imagePath = $request->file('image')->store('items', 'public');
        }

        $barang->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price_per_day' => $request->price_per_day,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate');
    }

    // 📌 Hapus barang + gambar
    public function destroy($id)
    {
        $barang = Item::findOrFail($id);

        // 🔒 Pastikan hanya Admin atau Pemilik sah yang bisa hapus
        if (Auth::user()->role !== 'admin' && $barang->user_id != Auth::id()) {
            abort(403, 'Akses Ditolak: Ini bukan barang milik Anda!');
        }

        // ❌ Hapus gambar dari storage
        if ($barang->image) {
            Storage::disk('public')->delete($barang->image);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }

    public function catalog()
    {
        $items = Item::with('category', 'owner')->get();
        return view('items.index', compact('items'));
    }
}