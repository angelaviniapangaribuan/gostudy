<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $rooms = Room::query()
            ->with('branch')
            ->where('is_active', true)
            ->when($request->integer('branch_id'), fn ($query, $branchId) => $query->where('branch_id', $branchId))
            ->orderBy('price_per_hour')
            ->get();

        return view('rooms.index', [
            'rooms' => $rooms,
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
            'selectedBranch' => $request->integer('branch_id'),
        ]);
    }

    public function show(string $slug): View
    {
        $room = Room::query()->with('branch')->where('is_active', true)->where('slug', $slug)->firstOrFail();

        return view('rooms.show', compact('room'));
    }
}
