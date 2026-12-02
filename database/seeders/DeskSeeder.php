<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TempleRow::query()->updateOrCreate(
            ['temple_name' => 'Temple 1'],
            [
                'temple_name' => 'Temple 1',
                'priest_name' => 'Priest 1',
                'city_name' => 'City 1',
                'phone_no' => 'Phone 1',
                'active' => true,
                'updated_on' => '2026-12-02',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\TempleRow::query()->updateOrCreate(
            ['temple_name' => 'Temple 2'],
            [
                'temple_name' => 'Temple 2',
                'priest_name' => 'Priest 2',
                'city_name' => 'City 2',
                'phone_no' => 'Phone 2',
                'active' => false,
                'updated_on' => '2026-12-03',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\TempleRow::query()->updateOrCreate(
            ['temple_name' => 'Temple 3'],
            [
                'temple_name' => 'Temple 3',
                'priest_name' => 'Priest 3',
                'city_name' => 'City 3',
                'phone_no' => 'Phone 3',
                'active' => true,
                'updated_on' => '2026-12-04',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Mandirroll Temple',
                'reach' => 'desk1@temple-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Mandirroll Temple',
                'reach' => 'desk2@temple-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Mandirroll Temple',
                'reach' => 'desk3@temple-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
