<?php

namespace App\Enums;

/**
 * The fixed answers to "Why do you want to join this action?".
 * Participants cannot type their own answer, which keeps moderation simple.
 */
enum JoinReason: string
{
    case Nature = 'nature';
    case MeetPeople = 'meet_people';
    case Environment = 'environment';

    public function label(): string
    {
        return match ($this) {
            self::Nature => 'For nature',
            self::MeetPeople => 'To meet people',
            self::Environment => 'To protect the environment',
        };
    }
}
