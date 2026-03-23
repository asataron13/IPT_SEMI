<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Borrow;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalItems' => Item::count(),
            'borrowed' => Borrow::where('status', 'Borrowed')->count(),
            'returned' => Borrow::where('status', 'Returned')->count(),
        ]);
    }
}
