<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\View\View;

class PageController extends Controller
{
    public function locations(): View
    {
        return view('pages.locations', [
            'branches' => Branch::query()->where('is_active', true)
                ->withCount(['rooms' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('name')->get(),
        ]);
    }

    public function studentPass(): View
    {
        return view('pages.student-pass');
    }

    public function faq(): View
    {
        return view('pages.faq');
    }

    public function about(): View
    {
        return view('pages.about');
    }
}
