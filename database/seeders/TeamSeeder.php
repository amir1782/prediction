<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1
        Team::query()->create([
            'en_name' => 'Argentina',
            'fa_name' => 'آرژانتین',
            'teams.rank' => 1,
            'group' => 'J',
            'flag_filename' => 'argentina.png'
        ]);

        // 2
        Team::query()->create([
            'en_name' => 'France',
            'fa_name' => 'فرانسه',
            'rank' => 2,
            'group' => 'I',
            'flag_filename' => 'france.png'
        ]);

        // 3
        Team::query()->create([
            'en_name' => 'Spain',
            'fa_name' => 'اسپانیا',
            'rank' => 3,
            'group' => 'H',
            'flag_filename' => 'spain.png'
        ]);

        // 4
        Team::query()->create([
            'en_name' => 'England',
            'fa_name' => 'انگلیس',
            'rank' => 4,
            'group' => 'L',
            'flag_filename' => 'england.png'
        ]);

        // 5
        Team::query()->create([
            'en_name' => 'Portugal',
            'fa_name' => 'پرتغال',
            'rank' => 5,
            'group' => 'K',
            'flag_filename' => 'portugal.png'
        ]);

        // 6
        Team::query()->create([
            'en_name' => 'Brazil',
            'fa_name' => 'برزیل',
            'rank' => 6,
            'group' => 'C',
            'flag_filename' => 'brazil.png'
        ]);

        // 7
        Team::query()->create([
            'en_name' => 'Morocco',
            'fa_name' => 'مراکش',
            'rank' => 7,
            'group' => 'C',
            'flag_filename' => 'morocco.png'
        ]);

        // 8
        Team::query()->create([
            'en_name' => 'Netherlands',
            'fa_name' => 'هلند',
            'rank' => 8,
            'group' => 'F',
            'flag_filename' => 'netherlands.png'
        ]);

        // 9
        Team::query()->create([
            'en_name' => 'Belgium',
            'fa_name' => 'بلژیک',
            'rank' => 9,
            'group' => 'G',
            'flag_filename' => 'belgium.png'
        ]);

        // 10
        Team::query()->create([
            'en_name' => 'Germany',
            'fa_name' => 'آلمان',
            'rank' => 10,
            'group' => 'E',
            'flag_filename' => 'germany.png'
        ]);

        // 11
        Team::query()->create([
            'en_name' => 'Croatia',
            'fa_name' => 'کرواسی',
            'rank' => 11,
            'group' => 'L',
            'flag_filename' => 'croatia.png'
        ]);

        // 13
        Team::query()->create([
            'en_name' => 'Colombia',
            'fa_name' => 'کلمبیا',
            'rank' => 13,
            'group' => 'K',
            'flag_filename' => 'colombia.png'
        ]);

        // 14
        Team::query()->create([
            'en_name' => 'Mexico',
            'fa_name' => 'مکزیک',
            'rank' => 14,
            'group' => 'A',
            'flag_filename' => 'mexico.png'
        ]);

        // 15
        Team::query()->create([
            'en_name' => 'Senegal',
            'fa_name' => 'سنگال',
            'rank' => 15,
            'group' => 'I',
            'flag_filename' => 'senegal.png'
        ]);

        // 16
        Team::query()->create([
            'en_name' => 'Uruguay',
            'fa_name' => 'اروگوئه',
            'rank' => 16,
            'group' => 'H',
            'flag_filename' => 'uruguay.png'
        ]);

        // 17
        Team::query()->create([
            'en_name' => 'United States',
            'fa_name' => 'آمریکا',
            'rank' => 17,
            'group' => 'D',
            'flag_filename' => 'united_states.png'
        ]);

        // 18
        Team::query()->create([
            'en_name' => 'Japan',
            'fa_name' => 'ژاپن',
            'rank' => 18,
            'group' => 'F',
            'flag_filename' => 'japan.png'
        ]);

        // 19
        Team::query()->create([
            'en_name' => 'Switzerland',
            'fa_name' => 'سوئیس',
            'rank' => 19,
            'group' => 'B',
            'flag_filename' => 'switzerland.png'
        ]);

        // 20
        Team::query()->create([
            'en_name' => 'Iran',
            'fa_name' => 'ایران',
            'rank' => 20,
            'group' => 'G',
            'flag_filename' => 'iran.png'
        ]);

        // 22
        Team::query()->create([
            'en_name' => 'Turkey',
            'fa_name' => 'ترکیه',
            'rank' => 22,
            'group' => 'D',
            'flag_filename' => 'turkey.png'
        ]);

        // 23
        Team::query()->create([
            'en_name' => 'Austria',
            'fa_name' => 'اتریش',
            'rank' => 23,
            'group' => 'J',
            'flag_filename' => 'austria.png'
        ]);

        // 24
        Team::query()->create([
            'en_name' => 'Ecuador',
            'fa_name' => 'اکوادور',
            'rank' => 24,
            'group' => 'E',
            'flag_filename' => 'ecuador.png'
        ]);

        // 25
        Team::query()->create([
            'en_name' => 'South Korea',
            'fa_name' => 'کره جنوبی',
            'rank' => 25,
            'group' => 'A',
            'flag_filename' => 'south_korea.png'
        ]);

        // 27
        Team::query()->create([
            'en_name' => 'Australia',
            'fa_name' => 'استرالیا',
            'rank' => 27,
            'group' => 'D',
            'flag_filename' => 'australia.png'
        ]);

        // 28
        Team::query()->create([
            'en_name' => 'Algeria',
            'fa_name' => 'الجزایر',
            'rank' => 28,
            'group' => 'J',
            'flag_filename' => 'algeria.png'
        ]);

        // 29
        Team::query()->create([
            'en_name' => 'Egypt',
            'fa_name' => 'مصر',
            'rank' => 29,
            'group' => 'G',
            'flag_filename' => 'egypt.png'
        ]);

        // 30
        Team::query()->create([
            'en_name' => 'Canada',
            'fa_name' => 'کانادا',
            'rank' => 30,
            'group' => 'B',
            'flag_filename' => 'canada.png'
        ]);

        // 31
        Team::query()->create([
            'en_name' => 'Norway',
            'fa_name' => 'نروژ',
            'rank' => 31,
            'group' => 'I',
            'flag_filename' => 'norway.png'
        ]);

        // 33
        Team::query()->create([
            'en_name' => 'Ivory Coast',
            'fa_name' => 'ساحل عاج',
            'rank' => 33,
            'group' => 'E',
            'flag_filename' => 'ivory_coast.png'
        ]);

        // 34
        Team::query()->create([
            'en_name' => 'Panama',
            'fa_name' => 'پاناما',
            'rank' => 34,
            'group' => 'L',
            'flag_filename' => 'panama.png'
        ]);

        // 38
        Team::query()->create([
            'en_name' => 'Sweden',
            'fa_name' => 'سوئد',
            'rank' => 38,
            'group' => 'F',
            'flag_filename' => 'sweden.png'
        ]);

        // 39
        Team::query()->create([
            'en_name' => 'Czech Republic',
            'fa_name' => 'جمهوری چک',
            'rank' => 39,
            'group' => 'A',
            'flag_filename' => 'czech_republic.png'
        ]);

        // 40
        Team::query()->create([
            'en_name' => 'Paraguay',
            'fa_name' => 'پاراگوئه',
            'rank' => 40,
            'group' => 'D',
            'flag_filename' => 'paraguay.png'
        ]);

        // 42
        Team::query()->create([
            'en_name' => 'Scotland',
            'fa_name' => 'اسکاتلند',
            'rank' => 42,
            'group' => 'C',
            'flag_filename' => 'scotland.png'
        ]);

        // 45
        Team::query()->create([
            'en_name' => 'Congo DR',
            'fa_name' => 'جمهوری دموکراتیک کنگو',
            'rank' => 45,
            'group' => 'K',
            'flag_filename' => 'congo.png'
        ]);

        // 46
        Team::query()->create([
            'en_name' => 'Tunisia',
            'fa_name' => 'تونس',
            'rank' => 46,
            'group' => 'F',
            'flag_filename' => 'tunisia.png'
        ]);

        // 50
        Team::query()->create([
            'en_name' => 'Uzbekistan',
            'fa_name' => 'ازبکستان',
            'rank' => 50,
            'group' => 'K',
            'flag_filename' => 'uzbekistan.png'
        ]);

        // 57
        Team::query()->create([
            'en_name' => 'Qatar',
            'fa_name' => 'قطر',
            'rank' => 57,
            'group' => 'B',
            'flag_filename' => 'qatar.png'
        ]);

        // 56
        Team::query()->create([
            'en_name' => 'Iraq',
            'fa_name' => 'عراق',
            'rank' => 56,
            'group' => 'I',
            'flag_filename' => 'iraq.png'
        ]);

        // 60
        Team::query()->create([
            'en_name' => 'South Africa',
            'fa_name' => 'آفریقای جنوبی',
            'rank' => 60,
            'group' => 'A',
            'flag_filename' => 'south_africa.png'
        ]);

        // 61
        Team::query()->create([
            'en_name' => 'Saudi Arabia',
            'fa_name' => 'عربستان صعودی',
            'rank' => 61,
            'group' => 'H',
            'flag_filename' => 'saudi_arabia.png'
        ]);

        // 63
        Team::query()->create([
            'en_name' => 'Jordan',
            'fa_name' => 'اردن',
            'rank' => 63,
            'group' => 'J',
            'flag_filename' => 'jordan.png'
        ]);

        // 64
        Team::query()->create([
            'en_name' => 'Bosnia and Herzegovina',
            'fa_name' => 'بوسنی و هرزگوین',
            'rank' => 64,
            'group' => 'B',
            'flag_filename' => 'bosnia_and_herzegovina.png'
        ]);

        // 67
        Team::query()->create([
            'en_name' => 'Cape Verde',
            'fa_name' => 'کیپ ورد',
            'rank' => 67,
            'group' => 'H',
            'flag_filename' => 'cape_verde.png'
        ]);

        // 73
        Team::query()->create([
            'en_name' => 'Ghana',
            'fa_name' => 'غنا',
            'rank' => 73,
            'group' => 'L',
            'flag_filename' => 'ghana.png'
        ]);

        // 82
        Team::query()->create([
            'en_name' => 'Curacao',
            'fa_name' => 'کوراسائو',
            'rank' => 82,
            'group' => 'E',
            'flag_filename' => 'curacao.png'
        ]);

        // 83
        Team::query()->create([
            'en_name' => 'Haiti',
            'fa_name' => 'هائیتی',
            'rank' => 83,
            'group' => 'C',
            'flag_filename' => 'haiti.png'
        ]);

        // 85
        Team::query()->create([
            'en_name' => 'New Zealand',
            'fa_name' => 'نیوزیلند',
            'rank' => 85,
            'group' => 'G',
            'flag_filename' => 'new_zealand.png'
        ]);
    }
}
