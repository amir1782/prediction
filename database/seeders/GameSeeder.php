<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

    // Getting teams' id

        $france_id = Team::where('en_name', 'France')->first()->id;
        $spain_id = Team::where('en_name', 'Spain')->first()->id;
        $argentina_id = Team::where('en_name', 'Argentina')->first()->id;
        $england_id = Team::where('en_name', 'England')->first()->id;
        $portugal_id = Team::where('en_name', 'Portugal')->first()->id;
        $brazil_id = Team::where('en_name', 'Brazil')->first()->id;
        $netherlands_id = Team::where('en_name', 'Netherlands')->first()->id;
        $morocco_id = Team::where('en_name', 'Morocco')->first()->id;
        $belgium_id = Team::where('en_name', 'Belgium')->first()->id;
        $germany_id = Team::where('en_name', 'Germany')->first()->id;
        $croatia_id = Team::where('en_name', 'Croatia')->first()->id;
        $colombia_id = Team::where('en_name', 'Colombia')->first()->id;
        $senegal_id = Team::where('en_name', 'Senegal')->first()->id;
        $mexico_id = Team::where('en_name', 'Mexico')->first()->id;
        $us_id = Team::where('en_name', 'United States')->first()->id;
        $uruguay_id = Team::where('en_name', 'Uruguay')->first()->id;
        $japan_id = Team::where('en_name', 'Japan')->first()->id;
        $switzerland_id = Team::where('en_name', 'Switzerland')->first()->id;
        $iran_id = Team::where('en_name', 'Iran')->first()->id;
        $turkey_id = Team::where('en_name', 'Turkey')->first()->id;
        $ecuador_id = Team::where('en_name', 'Ecuador')->first()->id;
        $austria_id = Team::where('en_name', 'Austria')->first()->id;
        $south_korea_id = Team::where('en_name', 'South Korea')->first()->id;
        $australia_id = Team::where('en_name', 'Australia')->first()->id;
        $algeria_id = Team::where('en_name', 'Algeria')->first()->id;
        $egypt_id = Team::where('en_name', 'Egypt')->first()->id;
        $canada_id = Team::where('en_name', 'Canada')->first()->id;
        $norway_id = Team::where('en_name', 'Norway')->first()->id;
        $panama_id = Team::where('en_name', 'Panama')->first()->id;
        $scotland_id = Team::where('en_name', 'Scotland')->first()->id;
        $paraguay_id = Team::where('en_name', 'Paraguay')->first()->id;
        $tunisia_id = Team::where('en_name', 'Tunisia')->first()->id;
        $ivory_coast_id = Team::where('en_name', 'Ivory Coast')->first()->id;
        $sweden_id = Team::where('en_name', 'Sweden')->first()->id;
        $czech_id = Team::where('en_name', 'Czech Republic')->first()->id;
        $uzbekistan_id = Team::where('en_name', 'Uzbekistan')->first()->id;
        $qatar_id = Team::where('en_name', 'Qatar')->first()->id;
        $congo_id = Team::where('en_name', 'Democratic Republic of the Congo')->first()->id;
        $iraq_id = Team::where('en_name', 'Iraq')->first()->id;
        $saudi_arabia_id = Team::where('en_name', 'Saudi Arabia')->first()->id;
        $south_africa_id = Team::where('en_name', 'South Africa')->first()->id;
        $jordan_id = Team::where('en_name', 'Jordan')->first()->id;
        $cape_verde_id = Team::where('en_name', 'Cape Verde')->first()->id;
        $bosnia_id = Team::where('en_name', 'Bosnia and Herzegovina')->first()->id;
        $ghana_id = Team::where('en_name', 'Ghana')->first()->id;
        $haiti_id = Team::where('en_name', 'Haiti')->first()->id;
        $new_zealand_id = Team::where('en_name', 'New Zealand')->first()->id;
        $curacao_id = Team::where('en_name', 'Curacao')->first()->id;

    // Setting Games

        // Day 1
        Game::query()->create([
            'team1_id' => $mexico_id,
            'team2_id' => $south_africa_id,
            'game_timestamp' => '2026-06-11 22:30:00'
        ]);

        //Day 2
        Game::query()->create([
            'team1_id' => $south_korea_id,
            'team2_id' => $czech_id,
            'game_timestamp' => '2026-06-12 05:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $canada_id,
            'team2_id' => $bosnia_id,
            'game_timestamp' => '2026-06-12 22:30:00'
        ]);

        //Day 3
        Game::query()->create([
            'team1_id' => $us_id,
            'team2_id' => $paraguay_id,
            'game_timestamp' => '2026-06-13 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $australia_id,
            'team2_id' => $turkey_id,
            'game_timestamp' => '2026-06-13 07:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $qatar_id,
            'team2_id' => $switzerland_id,
            'game_timestamp' => '2026-06-13 22:30:00'
        ]);

        //Day 4
        Game::query()->create([
            'team1_id' => $brazil_id,
            'team2_id' => $morocco_id,
            'game_timestamp' => '2026-06-14 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $haiti_id,
            'team2_id' => $scotland_id,
            'game_timestamp' => '2026-06-14 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $germany_id,
            'team2_id' => $curacao_id,
            'game_timestamp' => '2026-06-14 20:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $netherlands_id,
            'team2_id' => $japan_id,
            'game_timestamp' => '2026-06-14 23:30:00'
        ]);

        //Day 5
        Game::query()->create([
            'team1_id' => $ivory_coast_id,
            'team2_id' => $ecuador_id,
            'game_timestamp' => '2026-06-15 02:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $sweden_id,
            'team2_id' => $tunisia_id,
            'game_timestamp' => '2026-06-15 05:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $spain_id,
            'team2_id' => $cape_verde_id,
            'game_timestamp' => '2026-06-15 19:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $belgium_id,
            'team2_id' => $egypt_id,
            'game_timestamp' => '2026-06-15 22:30:00'
        ]);

        //Day 6
        Game::query()->create([
            'team1_id' => $saudi_arabia_id,
            'team2_id' => $uruguay_id,
            'game_timestamp' => '2026-06-16 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $iran_id,
            'team2_id' => $new_zealand_id,
            'game_timestamp' => '2026-06-16 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $austria_id,
            'team2_id' => $jordan_id,
            'game_timestamp' => '2026-06-16 07:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $france_id,
            'team2_id' => $senegal_id,
            'game_timestamp' => '2026-06-16 22:30:00'
        ]);

        //Day 7
        Game::query()->create([
            'team1_id' => $iraq_id,
            'team2_id' => $norway_id,
            'game_timestamp' => '2026-06-17 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $argentina_id,
            'team2_id' => $algeria_id,
            'game_timestamp' => '2026-06-17 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $portugal_id,
            'team2_id' => $congo_id,
            'game_timestamp' => '2026-06-17 20:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $england_id,
            'team2_id' => $croatia_id,
            'game_timestamp' => '2026-06-17 23:30:00'
        ]);

        //Day 8
        Game::query()->create([
            'team1_id' => $ghana_id,
            'team2_id' => $panama_id,
            'game_timestamp' => '2026-06-18 02:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $uzbekistan_id,
            'team2_id' => $colombia_id,
            'game_timestamp' => '2026-06-18 05:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $czech_id,
            'team2_id' => $south_africa_id,
            'game_timestamp' => '2026-06-18 19:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $switzerland_id,
            'team2_id' => $bosnia_id,
            'game_timestamp' => '2026-06-18 22:30:00'
        ]);

        //Day 9
        Game::query()->create([
            'team1_id' => $canada_id,
            'team2_id' => $qatar_id,
            'game_timestamp' => '2026-06-19 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $mexico_id,
            'team2_id' => $south_korea_id,
            'game_timestamp' => '2026-06-19 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $us_id,
            'team2_id' => $australia_id,
            'game_timestamp' => '2026-06-19 22:30:00'
        ]);

        //Day 10
        Game::query()->create([
            'team1_id' => $scotland_id,
            'team2_id' => $morocco_id,
            'game_timestamp' => '2026-06-20 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $brazil_id,
            'team2_id' => $haiti_id,
            'game_timestamp' => '2026-06-20 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $turkey_id,
            'team2_id' => $paraguay_id,
            'game_timestamp' => '2026-06-20 07:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $tunisia_id,
            'team2_id' => $japan_id,
            'game_timestamp' => '2026-06-20 07:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $netherlands_id,
            'team2_id' => $sweden_id,
            'game_timestamp' => '2026-06-20 20:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $germany_id,
            'team2_id' => $ivory_coast_id,
            'game_timestamp' => '2026-06-20 23:30:00'
        ]);

        //Day 11
        Game::query()->create([
            'team1_id' => $ecuador_id,
            'team2_id' => $curacao_id,
            'game_timestamp' => '2026-06-21 03:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $spain_id,
            'team2_id' => $saudi_arabia_id,
            'game_timestamp' => '2026-06-21 19:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $belgium_id,
            'team2_id' => $iran_id,
            'game_timestamp' => '2026-06-21 22:30:00'
        ]);

        //Day 12
        Game::query()->create([
            'team1_id' => $uruguay_id,
            'team2_id' => $cape_verde_id,
            'game_timestamp' => '2026-06-22 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $egypt_id,
            'team2_id' => $new_zealand_id,
            'game_timestamp' => '2026-06-22 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $argentina_id,
            'team2_id' => $austria_id,
            'game_timestamp' => '2026-06-22 20:30:00'
        ]);

        //Day 13
        Game::query()->create([
            'team1_id' => $france_id,
            'team2_id' => $iraq_id,
            'game_timestamp' => '2026-06-23 00:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $norway_id,
            'team2_id' => $senegal_id,
            'game_timestamp' => '2026-06-23 03:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $colombia_id,
            'team2_id' => $congo_id,
            'game_timestamp' => '2026-06-23 05:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $jordan_id,
            'team2_id' => $algeria_id,
            'game_timestamp' => '2026-06-23 06:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $portugal_id,
            'team2_id' => $uzbekistan_id,
            'game_timestamp' => '2026-06-23 20:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $england_id,
            'team2_id' => $ghana_id,
            'game_timestamp' => '2026-06-23 23:30:00'
        ]);

        //Day 14
        Game::query()->create([
            'team1_id' => $panama_id,
            'team2_id' => $croatia_id,
            'game_timestamp' => '2026-06-24 02:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $switzerland_id,
            'team2_id' => $canada_id,
            'game_timestamp' => '2026-06-24 22:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $bosnia_id,
            'team2_id' => $qatar_id,
            'game_timestamp' => '2026-06-24 22:30:00'
        ]);

        //Day 15
        Game::query()->create([
            'team1_id' => $scotland_id,
            'team2_id' => $brazil_id,
            'game_timestamp' => '2026-06-25 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $morocco_id,
            'team2_id' => $haiti_id,
            'game_timestamp' => '2026-06-25 01:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $czech_id,
            'team2_id' => $mexico_id,
            'game_timestamp' => '2026-06-25 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $south_africa_id,
            'team2_id' => $south_korea_id,
            'game_timestamp' => '2026-06-25 04:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $ecuador_id,
            'team2_id' => $germany_id,
            'game_timestamp' => '2026-06-25 23:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $curacao_id,
            'team2_id' => $ivory_coast_id,
            'game_timestamp' => '2026-06-25 23:30:00'
        ]);

        //Day 16
        Game::query()->create([
            'team1_id' => $tunisia_id,
            'team2_id' => $netherlands_id,
            'game_timestamp' => '2026-06-26 02:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $japan_id,
            'team2_id' => $sweden_id,
            'game_timestamp' => '2026-06-26 02:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $turkey_id,
            'team2_id' => $us_id,
            'game_timestamp' => '2026-06-26 05:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $paraguay_id,
            'team2_id' => $australia_id,
            'game_timestamp' => '2026-06-26 05:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $norway_id,
            'team2_id' => $france_id,
            'game_timestamp' => '2026-06-26 22:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $senegal_id,
            'team2_id' => $iraq_id,
            'game_timestamp' => '2026-06-26 22:30:00'
        ]);

        //Day 17
        Game::query()->create([
            'team1_id' => $uruguay_id,
            'team2_id' => $spain_id,
            'game_timestamp' => '2026-06-27 03:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $cape_verde_id,
            'team2_id' => $saudi_arabia_id,
            'game_timestamp' => '2026-06-27 03:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $iran_id,
            'team2_id' => $egypt_id,
            'game_timestamp' => '2026-06-27 06:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $new_zealand_id,
            'team2_id' => $belgium_id,
            'game_timestamp' => '2026-06-27 06:30:00'
        ]);

        //Day 18
        Game::query()->create([
            'team1_id' => $panama_id,
            'team2_id' => $england_id,
            'game_timestamp' => '2026-06-28 00:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $croatia_id,
            'team2_id' => $ghana_id,
            'game_timestamp' => '2026-06-28 00:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $colombia_id,
            'team2_id' => $portugal_id,
            'game_timestamp' => '2026-06-28 03:00:00'
        ]);
        Game::query()->create([
            'team1_id' => $congo_id,
            'team2_id' => $uzbekistan_id,
            'game_timestamp' => '2026-06-28 03:00:00'
        ]);
        Game::query()->create([
            'team1_id' => $jordan_id,
            'team2_id' => $argentina_id,
            'game_timestamp' => '2026-06-28 05:30:00'
        ]);
        Game::query()->create([
            'team1_id' => $algeria_id,
            'team2_id' => $austria_id,
            'game_timestamp' => '2026-06-28 05:30:00'
        ]);
    }
}
