<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class CampaignMedia extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'campaign_id',
        'campaign_version_id',
        'media_type',
        'file_path',
        'mime_type',
        'sort_order',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function campaignVersion(): BelongsTo
    {
        return $this->belongsTo(CampaignVersion::class);
    }

    /** Public URL of the stored file. */
    protected function url(): Attribute
    {
        return Attribute::get(
            fn (): string => Storage::disk('public')->url($this->file_path)
        );
    }

    public function isImage(): bool
    {
        return $this->media_type === 'image';
    }
}
