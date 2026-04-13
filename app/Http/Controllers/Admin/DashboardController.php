<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;
use App\Models\User;

class DashboardController extends Controller
{
    // Fungsi untuk menampilkan halaman utamanya
    public function index()
    {
        return view('admin.dashboard');
    }

    // Fungsi API rahasia untuk diambil oleh JavaScript secara Real-Time
    public function getRealtimeStats()
    {
        return response()->json([
            'total_items' => Item::sum('total'),
            'total_categories' => Category::count(),
            'active_lendings' => Lending::whereNull('return_date')->count(),
            'total_users' => User::count(),
        ]);
    }
}