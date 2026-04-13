<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        // Mengambil data item beserta kategori dan menghitung total peminjaman aktif
        $items = Item::with('category')->latest()->get();
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        // Mengambil master data categories untuk form select
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'total' => 'required|integer|min:1',
        ]);

        Item::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'total' => $request->total,
            'repair' => 0 // Default awal selalu 0
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item berhasil ditambahkan!');
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'total' => 'required|integer|min:1',
            'new_broke_item' => 'nullable|integer|min:0'
        ]);

        $newBroke = $request->input('new_broke_item', 0);
        
        // 1. Hitung perkiraan total repair nantinya
        $totalRepairNanti = $item->repair + $newBroke;

        // 2. Cegah jika total repair nantinya melebihi total fisik yang diinput
        if ($totalRepairNanti > $request->total) {
            return back()->withErrors([
                'new_broke_item' => "Gagal! Total barang rusak ($totalRepairNanti) tidak boleh melebihi total fisik barang ($request->total)."
            ])->withInput();
        }

        // 3. (Validasi Ekstra) Cegah jika Admin menurunkan total fisik, 
        // tapi ternyata jumlahnya lebih kecil dari barang yang sedang dipakai/rusak
        $sedangDipakai = $item->lending_total; // Memanggil accessor dari Model
        $minimalFisik = $item->repair + $sedangDipakai;
        
        if ($request->total < $minimalFisik) {
            return back()->withErrors([
                'total' => "Gagal! Total fisik minimal harus $minimalFisik (karena ada $item->repair rusak & $sedangDipakai sedang dipinjam)."
            ])->withInput();
        }

        // Jika semua validasi aman, eksekusi penyimpanannya!
        if ($newBroke > 0) {
            $item->repair = $totalRepairNanti;
        }

        $item->category_id = $request->category_id;
        $item->name = $request->name;
        $item->total = $request->total;
        $item->save();

        return redirect()->route('admin.items.index')->with('success', 'Item berhasil diperbarui!');
    }

    public function lendingDetails(Item $item)
    {
        $lendings = $item->lendings()->with('editor')->latest()->get();

        return view('admin.items.lending_details', compact('item', 'lendings'));
    }

    public function exportExcel()
    {
        return Excel::download(new ItemsExport, 'data_items.xlsx'); 
    }

    public function destroy($items)
    {
        $item = Item::find($items);
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Item berhasil dihapus!');
    }
}