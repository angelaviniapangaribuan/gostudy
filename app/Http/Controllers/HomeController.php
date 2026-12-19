<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'rooms' => Room::query()->with('branch')->where('is_active', true)->orderBy('id')->limit(3)->get(),
        ]);
    }
}
