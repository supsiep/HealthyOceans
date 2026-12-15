<?php

namespace App\Services;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\CampaignVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CampaignReviewService
{
    /**
     * Approve a version and make it the version visible to the public.
     * The previously published version is kept in the database as history.
     */
    public function approve(CampaignVersion $version, User $reviewer): void
    {
        DB::transaction(function () use ($version, $reviewer): void {
            [$campaign, $version] = $this->lockForReview($version);

            if ($campaign->isPublished()) {
                CampaignVersion::whereKey($campaign->current_version_id)
                    ->update(['status' => CampaignStatus::Superseded->value]);
            }

            $version->update([
                'status' => CampaignStatus::Approved,
                'approved_by_user_id' => $reviewer->getKey(),
                'approved_at' => now(),
                'rejected_by_user_id' => null,
                'rejected_at' => null,
            ]);

            // The main campaign now mirrors the approved version.
            $campaign->update([
                'current_version_id' => $version->getKey(),
                'title' => $version->title,
                'description' => $version->description,
                'goal_amount' => $version->goal_amount,
                'allows_donations' => $version->allows_donations,
                'allows_participation' => $version->allows_participation,
                'starts_at' => $version->starts_at,
                'location' => $version->location,
                'start_time' => $version->start_time,
                'status' => CampaignStatus::Approved,
                'approved_by_user_id' => $reviewer->getKey(),
                'approved_at' => now(),
            ]);
        });
    }

    /**
     * Reject a version. A published version stays visible; the campaign
     * itself is only marked as rejected if it was never published.
     */
    public function reject(CampaignVersion $version, User $reviewer): void
    {
        DB::transaction(function () use ($version, $reviewer): void {
            [$campaign, $version] = $this->lockForReview($version);

            $version->update([
                'status' => CampaignStatus::Rejected,
                'rejected_by_user_id' => $reviewer->getKey(),
                'rejected_at' => now(),
            ]);

            if (! $campaign->isPublished()) {
                $campaign->update(['status' => CampaignStatus::Rejected]);
            }
        });
    }

    /**
     * Lock the campaign and version rows and make sure the version is still
     * waiting for review. A soft-deleted campaign results in a 404.
     *
     * @return array{0: Campaign, 1: CampaignVersion}
     */
    private function lockForReview(CampaignVersion $version): array
    {
        $campaign = Campaign::whereKey($version->campaign_id)
            ->lockForUpdate()
            ->firstOrFail();

        $lockedVersion = CampaignVersion::whereKey($version->getKey())
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless(
            $lockedVersion->isPendingReview(),
            409,
            'This version is no longer waiting for review.'
        );

        return [$campaign, $lockedVersion];
    }
}
