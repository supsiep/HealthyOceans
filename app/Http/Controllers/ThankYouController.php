<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class ThankYouController extends Controller
{
    public function show(Request $request)
    {
        $authUser = auth()->user();
        $latestDonation = Donation::find($request->session()->get('thank_you_donation_id'));
        $donorName = trim(implode(' ', array_filter([
            $latestDonation?->donor_first_name,
            $latestDonation?->donor_last_name,
        ])));

        $user = [
            'name' => $latestDonation?->is_anonymous
                ? 'Anonymous donor'
                : ($donorName ?: ($authUser?->name ?? 'Guest')),
            'email' => $latestDonation?->is_anonymous
                ? null
                : ($latestDonation?->donor_email ?? $authUser?->email),
        ];

        $donation = [
            'amount'    => $latestDonation?->amount ?? 25,
            'type'      => $latestDonation?->frequency === 'monthly' ? 'Monthly' : 'One time',
            'area'      => match ($latestDonation?->purpose) {
                'habitats' => 'Restoring marine habitats',
                'pollution' => 'Reducing ocean pollution',
                'wildlife' => 'Protecting marine wildlife',
                default => 'Pacific Ocean',
            },
            'date'      => ($latestDonation?->created_at ?? now())->format('d-m-Y'),
            'weight'    => '15KG',
            'donations' => '486',
            'was_saved' => $latestDonation !== null,
        ];

        return view('thank-you', compact('donation', 'user'));
    }
}
