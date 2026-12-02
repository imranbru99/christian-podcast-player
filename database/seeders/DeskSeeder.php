<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CastEpisode::query()->updateOrCreate(
            ['episode_title' => 'Episode 1'],
            [
                'episode_title' => 'Episode 1',
                'speaker_name' => 'Speaker 1',
                'heard_on' => '2026-12-02',
                'scripture' => 'Scripture 1',
                'paused_at' => 3,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 1.'
            ]
        );
        \App\Models\CastEpisode::query()->updateOrCreate(
            ['episode_title' => 'Episode 2'],
            [
                'episode_title' => 'Episode 2',
                'speaker_name' => 'Speaker 2',
                'heard_on' => '2026-12-03',
                'scripture' => 'Scripture 2',
                'paused_at' => 7,
                'finished' => false,
                'takeaway' => 'Notes for takeaway on record 2.'
            ]
        );
        \App\Models\CastEpisode::query()->updateOrCreate(
            ['episode_title' => 'Episode 3'],
            [
                'episode_title' => 'Episode 3',
                'speaker_name' => 'Speaker 3',
                'heard_on' => '2026-12-04',
                'scripture' => 'Scripture 3',
                'paused_at' => 11,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sanctcast Ministry',
                'reach' => 'desk1@christian-podcast-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Sanctcast Ministry',
                'reach' => 'desk2@christian-podcast-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Sanctcast Ministry',
                'reach' => 'desk3@christian-podcast-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
