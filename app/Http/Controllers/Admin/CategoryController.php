<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Exports\CategoriesExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Menampilkan Halaman Tabel Kategori
    public function index()
    {
        // withCount('items') akan otomatis menghitung jumlah relasi
        // dan menyimpannya di variabel 'items_count'
        $categories = Category::withCount('items')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    // 2. Menampilkan Halaman Form Tambah
    public function create()
    {
        return view('admin.categories.create');
    }

    // 3. Proses Menyimpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'division_pj' => 'required|string', // Validasi dari select option
        ]);

        Category::create($request->all());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    // 4. Menampilkan Halaman Form Edit
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // 5. Proses Menyimpan Perubahan Edit
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'division_pj' => 'required|string',
        ]);

        $category->update($request->all());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // 6. Proses Menghapus Kategori
    public function destroy(Category $category)
    {
        if ($category->items()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki items!');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }

    public function exportExcel()
    {
        return Excel::download(new CategoriesExport, 'data_categories.xlsx'); 
    }
}

