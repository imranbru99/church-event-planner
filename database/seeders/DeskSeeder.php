<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ParishEvent::query()->updateOrCreate(
            ['event_name' => 'Event 1'],
            [
                'event_name' => 'Event 1',
                'meets_on' => '2026-12-02',
                'room_name' => 'Room 1',
                'minister' => 'Minister 1',
                'expected' => 3,
                'kind' => 'worship',
                'bulletin_note' => 'Notes for bulletin line on record 1.'
            ]
        );
        \App\Models\ParishEvent::query()->updateOrCreate(
            ['event_name' => 'Event 2'],
            [
                'event_name' => 'Event 2',
                'meets_on' => '2026-12-03',
                'room_name' => 'Room 2',
                'minister' => 'Minister 2',
                'expected' => 7,
                'kind' => 'meeting',
                'bulletin_note' => 'Notes for bulletin line on record 2.'
            ]
        );
        \App\Models\ParishEvent::query()->updateOrCreate(
            ['event_name' => 'Event 3'],
            [
                'event_name' => 'Event 3',
                'meets_on' => '2026-12-04',
                'room_name' => 'Room 3',
                'minister' => 'Minister 3',
                'expected' => 11,
                'kind' => 'meal',
                'bulletin_note' => 'Notes for bulletin line on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Parishgrid Ministry',
                'reach' => 'desk1@church-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Parishgrid Ministry',
                'reach' => 'desk2@church-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Parishgrid Ministry',
                'reach' => 'desk3@church-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
