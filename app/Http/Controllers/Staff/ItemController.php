<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        // Staff hanya butuh melihat data, tidak perlu CRUD
        $items = Item::with('category')->latest()->get();
        return view('staff.items.index', compact('items'));
    }
}