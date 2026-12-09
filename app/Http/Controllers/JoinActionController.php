<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\View\View;

class JoinActionController extends Controller
{
    public function show(Campaign $campaign): View
    {
        if ($campaign->status !== 'approved') {
            abort(404);
        }

        $campaign->load(['user', 'media']);

        $details = [
            'category' => 'Sport action',
            'date' => 'Monday 14 Dec 2027',
            'location' => 'Scheveningen beach, The Hague',
            'distance' => '5km',
            'bottlesCollected' => 490,
            'bottlesGoal' => 1500,
            'signedUp' => 68,
        ];

        return view('campaigns.join', compact('campaign', 'details'));
    }
}
