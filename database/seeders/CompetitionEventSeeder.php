<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CompetitionEvent;
use Illuminate\Database\Seeder;

class CompetitionEventSeeder extends Seeder
{
    private const PAKALIVE_NOVEMBER_2026 = 'https://www.youtube.com/watch?v=9yqgwmWVSlI';

    /**
     * Canonical official Cygames CM & LoH competition schedule definitions.
     *
     * @var array<string, array<string, mixed>>
     */
    public const OFFICIAL_EVENTS = [
        'cm-2026-10' => [
            'event_key' => 'cm-2026-10',
            'event_type' => 'champions_meeting',
            'event_name' => 'Champions Meeting CLASSIC',
            'year' => 2026,
            'month' => 10,
            'period' => 'exact',
            'date_label' => '20 Oktober 2026',
            'start_date' => '2026-10-20',
            'venue' => 'Kyoto',
            'surface' => 'turf',
            'distance' => 2200,
            'distance_category' => 'middle',
            'direction' => 'right_outer',
            'season' => 'autumn',
            'time_of_day' => 'day',
            'weather' => 'cloudy',
            'track_condition' => 'good',
            'special_rule' => null,
            'source_name' => 'Cygames',
            'source_url' => 'https://umamusume.jp/news/detail?id=3483',
        ],
        'loh-2026-11' => [
            'event_key' => 'loh-2026-11',
            'event_type' => 'league_of_heroes',
            'event_name' => 'League of Heroes',
            'year' => 2026,
            'month' => 11,
            'period' => 'exact',
            'date_label' => '22 November 2026',
            'start_date' => '2026-11-22',
            'venue' => 'Kyoto',
            'surface' => 'turf',
            'distance' => 3000,
            'distance_category' => 'long',
            'direction' => 'right_outer',
            'season' => 'autumn',
            'time_of_day' => 'day',
            'weather' => 'random',
            'track_condition' => 'random',
            'special_rule' => null,
            'source_name' => 'Cygames',
            'source_url' => 'https://umamusume.jp/news/detail?id=3525',
        ],
        'cm-2026-12' => [
            'event_key' => 'cm-2026-12',
            'event_type' => 'champions_meeting',
            'event_name' => 'Champions Meeting LONG',
            'year' => 2026,
            'month' => 12,
            'period' => 'exact',
            'date_label' => '21 Desember 2026',
            'start_date' => '2026-12-21',
            'venue' => 'Nakayama',
            'surface' => 'turf',
            'distance' => 2500,
            'distance_category' => 'long',
            'direction' => 'right_inner',
            'season' => 'winter',
            'time_of_day' => 'day',
            'weather' => 'sunny',
            'track_condition' => 'good',
            'special_rule' => null,
            'source_name' => 'Cygames',
            'source_url' => self::PAKALIVE_NOVEMBER_2026,
        ],
        'cm-2027-01' => [
            'event_key' => 'cm-2027-01',
            'event_type' => 'champions_meeting',
            'event_name' => 'Champions Meeting CLASSIC',
            'year' => 2027,
            'month' => 1,
            'period' => 'late',
            'date_label' => 'Akhir Januari 2027',
            'start_date' => null,
            'venue' => 'Tokyo',
            'surface' => 'turf',
            'distance' => 2400,
            'distance_category' => 'middle',
            'direction' => 'left',
            'season' => 'winter',
            'time_of_day' => 'day',
            'weather' => 'sunny',
            'track_condition' => 'good',
            'special_rule' => null,
            'source_name' => 'Cygames',
            'source_url' => self::PAKALIVE_NOVEMBER_2026,
        ],
        'loh-2027-02' => [
            'event_key' => 'loh-2027-02',
            'event_type' => 'league_of_heroes',
            'event_name' => 'League of Heroes',
            'year' => 2027,
            'month' => 2,
            'period' => 'mid',
            'date_label' => 'Pertengahan Februari 2027',
            'start_date' => null,
            'venue' => 'Funabashi',
            'surface' => 'dirt',
            'distance' => 2400,
            'distance_category' => 'middle',
            'direction' => 'left',
            'season' => 'winter',
            'time_of_day' => 'day',
            'weather' => 'random',
            'track_condition' => 'random',
            'special_rule' => null,
            'source_name' => 'Cygames',
            'source_url' => self::PAKALIVE_NOVEMBER_2026,
        ],
        'cm-2027-03' => [
            'event_key' => 'cm-2027-03',
            'event_type' => 'champions_meeting',
            'event_name' => 'Champions Meeting MILE',
            'year' => 2027,
            'month' => 3,
            'period' => 'late',
            'date_label' => 'Akhir Maret 2027',
            'start_date' => null,
            'venue' => null,
            'surface' => 'turf',
            'distance' => null,
            'distance_category' => 'mile',
            'direction' => null,
            'season' => null,
            'time_of_day' => null,
            'weather' => null,
            'track_condition' => null,
            'special_rule' => 'no_debuff',
            'source_name' => 'Cygames',
            'source_url' => self::PAKALIVE_NOVEMBER_2026,
        ],
        'cm-2027-04' => [
            'event_key' => 'cm-2027-04',
            'event_type' => 'champions_meeting',
            'event_name' => 'Champions Meeting CLASSIC',
            'year' => 2027,
            'month' => 4,
            'period' => 'late',
            'date_label' => 'Akhir April 2027',
            'start_date' => null,
            'venue' => null,
            'surface' => 'turf',
            'distance' => null,
            'distance_category' => 'middle',
            'direction' => null,
            'season' => null,
            'time_of_day' => null,
            'weather' => null,
            'track_condition' => null,
            'special_rule' => null,
            'source_name' => 'Cygames',
            'source_url' => self::PAKALIVE_NOVEMBER_2026,
        ],
        'loh-2027-05' => [
            'event_key' => 'loh-2027-05',
            'event_type' => 'league_of_heroes',
            'event_name' => 'League of Heroes',
            'year' => 2027,
            'month' => 5,
            'period' => 'late',
            'date_label' => 'Akhir Mei 2027',
            'start_date' => null,
            'venue' => null,
            'surface' => 'turf',
            'distance' => null,
            'distance_category' => 'long',
            'direction' => null,
            'season' => null,
            'time_of_day' => null,
            'weather' => null,
            'track_condition' => null,
            'special_rule' => null,
            'source_name' => 'Cygames',
            'source_url' => self::PAKALIVE_NOVEMBER_2026,
        ],
    ];

    /**
     * Run the database seeds.
     * Inserts the officially announced Cygames competition events.
     * Guaranteed to be idempotent: running multiple times never duplicates rows.
     */
    public function run(): void
    {
        foreach (self::OFFICIAL_EVENTS as $event) {
            CompetitionEvent::updateOrCreate(
                [
                    'event_key' => $event['event_key'],
                ],
                $event
            );
        }
    }
}
