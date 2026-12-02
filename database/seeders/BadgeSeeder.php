<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'code' => 'first_donation',
                'name' => 'Eerste donatie',
                'description' => 'Heeft voor het eerst een succesvolle donatie gedaan.',
                'icon_path' => null,
                'is_active' => true,
            ],
            [
                'code' => 'donor_10',
                'name' => 'Supporter',
                'description' => 'Heeft in totaal minimaal €10 gedoneerd.',
                'icon_path' => null,
                'is_active' => true,
            ],
            [
                'code' => 'donor_100',
                'name' => 'Grote supporter',
                'description' => 'Heeft in totaal minimaal €100 gedoneerd.',
                'icon_path' => null,
                'is_active' => true,
            ],
            [
                'code' => 'first_campaign',
                'name' => 'Initiatiefnemer',
                'description' => 'Heeft voor het eerst een actie aangemaakt.',
                'icon_path' => null,
                'is_active' => true,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::query()->updateOrCreate(
                ['code' => $badge['code']],
                $badge
            );
        }
    }
}
