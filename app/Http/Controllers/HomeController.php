<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $actions = Campaign::with(['media' => function ($query) {
            $query->orderBy('sort_order');
        }])
            ->where('status', 'approved')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('actions'));
    }
}
