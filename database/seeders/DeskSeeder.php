<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\NiyyahAim::query()->updateOrCreate(
            ['niyyah_name' => 'Niyyah 1'],
            [
                'niyyah_name' => 'Niyyah 1',
                'review_on' => '2026-12-02',
                'proof' => 'Proof you accept 1',
                'seen' => true,
                'weeks' => 3,
                'sphere' => 'salah',
                'review' => 'Notes for review on record 1.'
            ]
        );
        \App\Models\NiyyahAim::query()->updateOrCreate(
            ['niyyah_name' => 'Niyyah 2'],
            [
                'niyyah_name' => 'Niyyah 2',
                'review_on' => '2026-12-03',
                'proof' => 'Proof you accept 2',
                'seen' => false,
                'weeks' => 7,
                'sphere' => 'quran',
                'review' => 'Notes for review on record 2.'
            ]
        );
        \App\Models\NiyyahAim::query()->updateOrCreate(
            ['niyyah_name' => 'Niyyah 3'],
            [
                'niyyah_name' => 'Niyyah 3',
                'review_on' => '2026-12-04',
                'proof' => 'Proof you accept 3',
                'seen' => true,
                'weeks' => 11,
                'sphere' => 'character',
                'review' => 'Notes for review on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Niyyahgoal Masjid',
                'reach' => 'desk1@islamic-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Niyyahgoal Masjid',
                'reach' => 'desk2@islamic-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Niyyahgoal Masjid',
                'reach' => 'desk3@islamic-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
