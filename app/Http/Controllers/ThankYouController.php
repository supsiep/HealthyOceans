<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThankYouController extends Controller
{
    public function show(Request $request)
    {
        $authUser = auth()->user();

        $user = [
            'name'  => $authUser?->name ?? 'Guest',
            'email' => $authUser?->email ?? 'guest@example.com',
        ];

        $latestDonation = $authUser?->donations()->latest()->first();

        $donation = [
            'amount'    => $latestDonation?->amount ?? 25,
            'type'      => 'One time',
            'area'      => 'Pacific Ocean',
            'date'      => ($latestDonation?->created_at ?? now())->format('d-m-Y'),
            'weight'    => '15KG',
            'donations' => '486',
        ];

        return view('thank-you', compact('donation', 'user'));
    }
}
