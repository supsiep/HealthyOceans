<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DonationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $isAnonymous = $request->boolean('anonymous');

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:99999999.99'],
            'frequency' => ['required', Rule::in(['one-time', 'monthly'])],
            'area' => ['required', Rule::in(['habitats', 'pollution', 'wildlife'])],
            'first_name' => [Rule::requiredIf(! $isAnonymous), 'nullable', 'string', 'max:100'],
            'last_name' => [Rule::requiredIf(! $isAnonymous), 'nullable', 'string', 'max:100'],
            'email' => [Rule::requiredIf(! $isAnonymous), 'nullable', 'email', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
            'anonymous' => ['sometimes', 'boolean'],
        ]);

        $donation = Donation::create([
            'user_id' => $request->user()?->id,
            'amount' => $validated['amount'],
            'currency' => 'EUR',
            'purpose' => $validated['area'],
            'status' => 'pending',
            'frequency' => $validated['frequency'],
            'is_anonymous' => $isAnonymous,
            'donor_first_name' => $isAnonymous ? null : ($validated['first_name'] ?? null),
            'donor_last_name' => $isAnonymous ? null : ($validated['last_name'] ?? null),
            'donor_email' => $isAnonymous ? null : ($validated['email'] ?? null),
            'message' => $validated['message'] ?? null,
        ]);

        $request->session()->put('thank_you_donation_id', $donation->id);

        return redirect()->route('thank-you');
    }
}
