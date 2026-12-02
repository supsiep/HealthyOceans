<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignMedia extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'campaign_id',
        'media_type',
        'file_path',
        'mime_type',
        'sort_order',
    ];

    protected $table = 'campaign_media';

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
