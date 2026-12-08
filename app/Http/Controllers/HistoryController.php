<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $donations = $user->donations()
            ->with('campaign')
            ->latest()
            ->paginate(10, ['*'], 'donations_page');

        $campaigns = $user->campaigns()
            ->latest()
            ->paginate(10, ['*'], 'campaigns_page');

        $badges = $user->badges()
            ->orderByPivot('awarded_at', 'desc')
            ->paginate(10, ['*'], 'badges_page');

        return view('history.index', compact('donations', 'campaigns', 'badges'));
    }
}
