<?php

namespace App\Services;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\CampaignVersion;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class CampaignService
{
    private const MAX_MEDIA_FILES = 5;

    /**
     * Create a campaign together with its first version.
     *
     * @param  array<string, mixed>  $data  Validated campaign attributes.
     * @param  array<int, UploadedFile>  $files
     */
    public function create(User $owner, array $data, array $files = []): Campaign
    {
        $storedPaths = [];

        try {
            return DB::transaction(function () use ($owner, $data, $files, &$storedPaths): Campaign {
                // This record keeps the same ID for the whole lifetime of the campaign.
                $campaign = $owner->campaigns()->create([
                    ...$data,
                    'status' => CampaignStatus::PendingReview,
                ]);

                $version = $campaign->versions()->create([
                    ...$data,
                    'version_number' => 1,
                    'status' => CampaignStatus::PendingReview,
                ]);

                $this->storeUploadedMedia($campaign, $version, $files, $storedPaths);

                return $campaign;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }
    }

    /**
     * Save edits as a new version. The currently published version is not changed.
     *
     * @param  array<string, mixed>  $data  Validated campaign attributes.
     * @param  array<int, UploadedFile>  $newFiles
     * @param  array<int, int>  $keepMediaIds  Media of the edited version to carry over.
     *
     * @throws ValidationException
     */
    public function submitNewVersion(
        Campaign $campaign,
        array $data,
        array $newFiles = [],
        array $keepMediaIds = [],
    ): CampaignVersion {
        $sourceVersion = $campaign->versionForEditing()
            ?? throw (new ModelNotFoundException())->setModel(CampaignVersion::class);

        // Only media from the version being edited may be kept.
        $existingMedia = $sourceVersion->media()
            ->whereIn('id', $keepMediaIds)
            ->get();

        if ($existingMedia->count() !== count($keepMediaIds)) {
            throw ValidationException::withMessages([
                'keep_media' => 'One or more selected media files are invalid.',
            ]);
        }

        if ($existingMedia->count() + count($newFiles) > self::MAX_MEDIA_FILES) {
            throw ValidationException::withMessages([
                'media' => 'A campaign can have a maximum of '.self::MAX_MEDIA_FILES.' media files.',
            ]);
        }

        $storedPaths = [];

        try {
            return DB::transaction(function () use ($campaign, $data, $existingMedia, $newFiles, &$storedPaths): CampaignVersion {
                // Lock the campaign while the next version number is determined.
                $lockedCampaign = Campaign::whereKey($campaign->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                // A draft that is still waiting for review is replaced by this one.
                // The published version is not changed.
                $lockedCampaign->versions()
                    ->pending()
                    ->update(['status' => CampaignStatus::Superseded->value]);

                $newVersion = $lockedCampaign->versions()->create([
                    ...$data,
                    'version_number' => ($lockedCampaign->versions()->max('version_number') ?? 0) + 1,
                    'status' => CampaignStatus::PendingReview,
                ]);

                // Link the kept files to the new version. The physical files are reused.
                foreach ($existingMedia as $index => $media) {
                    $lockedCampaign->media()->create([
                        'campaign_version_id' => $newVersion->getKey(),
                        'media_type' => $media->media_type,
                        'file_path' => $media->file_path,
                        'mime_type' => $media->mime_type,
                        'sort_order' => $index,
                    ]);
                }

                $this->storeUploadedMedia(
                    $lockedCampaign,
                    $newVersion,
                    $newFiles,
                    $storedPaths,
                    $existingMedia->count(),
                );

                // A campaign that has never been published mirrors its latest draft,
                // so the owner sees what was submitted. A published campaign keeps
                // showing its approved data until the new version is approved.
                if (! $lockedCampaign->isPublished()) {
                    $lockedCampaign->update([
                        ...$data,
                        'status' => CampaignStatus::PendingReview,
                    ]);
                }

                return $newVersion;
            });
        } catch (Throwable $exception) {
            // Remove newly uploaded files if the database transaction fails.
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }
    }

    /**
     * Store uploaded files and link them to a campaign version.
     *
     * Every stored path is appended to $storedPaths, so the caller can
     * delete the files again when the surrounding transaction fails.
     *
     * @param  array<int, UploadedFile>  $files
     * @param  array<int, string>  $storedPaths
     */
    private function storeUploadedMedia(
        Campaign $campaign,
        CampaignVersion $version,
        array $files,
        array &$storedPaths,
        int $startingOrder = 0,
    ): void {
        foreach ($files as $index => $file) {
            $path = $file->store("campaigns/{$campaign->getKey()}", 'public');

            if ($path === false) {
                throw new RuntimeException('Uploading a media file failed.');
            }

            $storedPaths[] = $path;

            $mimeType = $file->getMimeType() ?: $file->getClientMimeType();

            $campaign->media()->create([
                'campaign_version_id' => $version->getKey(),
                'media_type' => str_starts_with($mimeType, 'image/') ? 'image' : 'video',
                'file_path' => $path,
                'mime_type' => $mimeType,
                'sort_order' => $startingOrder + $index,
            ]);
        }
    }
}
