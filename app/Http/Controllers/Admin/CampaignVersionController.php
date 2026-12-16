<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampaignVersion;
use App\Services\CampaignReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administrator review of submitted campaign versions.
 * Access is restricted by the `can:review-campaigns` middleware in routes/web.php.
 */
class CampaignVersionController extends Controller
{
    public function __construct(private readonly CampaignReviewService $reviews)
    {
    }

    /**
     * Show all versions waiting for review.
     */
    public function pending(): View
    {
        $versions = CampaignVersion::query()
            ->with(['campaign.user', 'campaign.currentVersion', 'media'])
            ->pending()
            ->whereHas('campaign')
            ->latest()
            ->paginate(12);

        return view('admin.campaigns.pending', compact('versions'));
    }

    /**
     * Approve a version and make it the version visible to the public.
     */
    public function approve(Request $request, CampaignVersion $version): RedirectResponse
    {
        $this->reviews->approve($version, $request->user());

        return redirect()
            ->route('admin.campaigns.pending')
            ->with('status', 'Campaign version approved and published.');
    }

    /**
     * Reject a version while keeping the currently published version unchanged.
     */
    public function reject(Request $request, CampaignVersion $version): RedirectResponse
    {
        $this->reviews->reject($version, $request->user());

        return redirect()
            ->route('admin.campaigns.pending')
            ->with('status', 'Campaign version rejected.');
    }
}
