<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $campaigns = Campaign::query()
            ->where(function (Builder $query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('donations', fn (Builder $donations) => $donations->where('user_id', $user->id));
            })
            ->latest()
            ->paginate(12);

        return view('dashboard', compact('campaigns'));
    }
}
