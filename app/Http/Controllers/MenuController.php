<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('menu.index', [
            'categories' => MenuItem::query()->where('is_available', true)
                ->orderBy('category')->orderBy('name')->get()->groupBy('category'),
        ]);
    }
}
