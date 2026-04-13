<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\lending;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_items = Item::count();
        $available_items = Item::get()->sum(fn($item) => $item->available);
        $total_categories = Category::count();
        $active_lendings = lending::whereNull('return_date')->count();
        $recent_lendings = lending::with(['items', 'editor'])
            ->whereNull('return_date')
            ->orWhere('return_date', '>', now())
            ->latest()
            ->take(5)
            ->get();

        return view('staff.dashboard', compact(
            'total_items',
            'available_items',
            'total_categories',
            'active_lendings',
            'recent_lendings'
        ));
    }

    public function stats()
    {
        $total_items = Item::count();
        $available_items = Item::get()->sum(fn($item) => $item->available);
        $total_categories = Category::count();
        $active_lendings = lending::whereNull('return_date')->count();

        return response()->json([
            'total_items' => $total_items,
            'available_items' => $available_items,
            'total_categories' => $total_categories,
            'active_lendings' => $active_lendings,
        ]);
    }
}

