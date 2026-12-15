<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasStartTime
{
    /**
     * The start time as "HH:MM". Some databases return "HH:MM:SS".
     */
    protected function startTime(): Attribute
    {
        return Attribute::get(
            fn (?string $value): ?string => $value === null ? null : substr($value, 0, 5)
        );
    }
}
