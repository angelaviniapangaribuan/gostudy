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
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();
        $defaultBranch = $branches->firstWhere('slug', 'unj-rawamangun') ?? $branches->first();
        $selectedBranch = $request->exists('branch_id') ? $request->integer('branch_id') : (int) ($defaultBranch?->id ?? 0);
        if ($selectedBranch && ! $branches->contains('id', $selectedBranch)) {
            $selectedBranch = (int) ($defaultBranch?->id ?? 0);
        }

        $rooms = Room::query()
            ->with('branch')
            ->where('is_active', true)
            ->when($selectedBranch, fn ($query, $branchId) => $query->where('branch_id', $branchId))
            ->orderBy('price_per_hour')
            ->get();

        return view('rooms.index', [
            'rooms' => $rooms,
            'branches' => $branches,
            'selectedBranch' => $selectedBranch,
        ]);
    }

    public function show(string $slug): View
    {
        $room = Room::query()->with('branch')->where('is_active', true)->where('slug', $slug)->firstOrFail();

        return view('rooms.show', compact('room'));
    }
}
