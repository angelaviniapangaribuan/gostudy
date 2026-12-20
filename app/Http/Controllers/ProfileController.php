<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bookings = $request->user()->bookings()->with(['branch', 'room'])->latest()->get();
        $fnbOrders = $request->user()->fnbOrders()->with(['branch', 'items'])->latest()->get();

        $history = $bookings->concat($fnbOrders)->sortByDesc('created_at')->values();

        return view('profile.index', compact('history'));
    }
}
