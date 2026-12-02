<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThankYouController extends Controller
{
    public function show(Request $request)
    {
        $user =[
            'name' => 'Guest',
            'email' => 'guest@example.com'
        ];

        $donation = [
            'amount' => 25,
            'type'   => 'One time',
            'area'   => 'Pacific Ocean',
            'date'   => now()->format('d-m-Y'),
            'weight' => '15KG',
            'donations' => '486',
        ];

        return view('thank-you', compact('donation', 'user'));
    }
}
