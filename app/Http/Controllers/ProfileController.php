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

        $studentPassActive = $request->user()->bookings()->where('student_pass_used', true)->exists();

        return view('profile.index', [
            'history' => $history,
            'studentPassActive' => $studentPassActive,
        ]);
    }

    public function update(Request $request): mixed
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $request->user()->update(['name' => $data['name']]);

        return redirect()->route('profile.index')->with('status', 'Nama profil berhasil diperbarui.');
    }
}
