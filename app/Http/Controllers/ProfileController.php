<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Campaign;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $totalDonations = $user->donations()->paid()->sum('amount');

        $topCampaigns = Campaign::query()
            ->where('campaign_status', '!=', 'rejected')
            ->with(['currentVersion.media', 'latestVersion.media'])
            ->withSum([
                'donations as raised_amount' => fn ($query) => $query->where('status', 'paid'),
            ], 'amount')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('participants', fn ($query) => $query->where('users.id', $user->id));
            })
            ->orderByDesc('raised_amount')
            ->orderByDesc('campaigns.created_at')
            ->limit(3)
            ->get();

        return view('profile.edit', [
            'user' => $request->user(),
            'totalDonations' => $totalDonations,
            'topCampaigns' => $topCampaigns,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Display the user's actions.
     */
    public function actions(Request $request): View
    {
        $user = $request->user();

        $validated = $request->validate([
            'filter' => ['nullable', 'in:all,owner,participant'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $filter = $validated['filter'] ?? 'all';
        $search = trim($validated['search'] ?? '');

        $campaigns = Campaign::query()
            ->where('campaign_status', '!=', 'rejected')
            ->with([
                'user',
                'currentVersion.media',
                'latestVersion.media',
                'pendingVersion',
            ])
            ->withSum([
                'donations as raised_amount' => fn ($query) => $query->where('status', 'paid'),
            ], 'amount');

        if ($search !== '') {
            $campaigns->where(function ($query) use ($search) {
                $query->whereHas('currentVersion', function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%");
                })->orWhere(function ($query) use ($search) {
                    $query->whereNull('current_version_id')
                        ->whereHas('latestVersion', function ($query) use ($search) {
                            $query->where('title', 'like', "%{$search}%");
                        });
                });
            });
        }

        return view('profile.actions', [
            'campaigns' => $campaigns->latest()->get(),
            'filter' => $filter,
            'search' => $search,
        ]);
    }
}
