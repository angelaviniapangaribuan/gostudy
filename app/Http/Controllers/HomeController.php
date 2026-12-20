<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Room;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'rooms' => Room::query()->with('branch')->where('is_active', true)->orderBy('id')->limit(3)->get(),
            'branches' => Branch::query()->where('is_active', true)
                ->withCount(['rooms' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('name')->get(),
        ]);
    }
}
