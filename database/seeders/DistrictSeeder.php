<?php

namespace Database\Seeders;

use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = [
            'Улан-Удэ',
            'Баргузинский район',
            'Баунтовский эвенкийский район',
            'Бичурский район',
            'Джидинский район',
            'Еравнинский район',
            'Заиграевский район',
            'Закаменский район',
            'Иволгинский район',
            'Кабанский район',
            'Кижингинский район',
            'Курумканский район',
            'Кяхтинский район',
            'Муйский район',
            'Мухоршибирский район',
            'Окинский район',
            'Прибайкальский район',
            'Северо-Байкальский район',
            'Селенгинский район',
            'Тарбагатайский район',
            'Тункинский район',
            'Хоринский район',
        ];

        foreach ($districts as $name) {
            District::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'lat' => null,
                'lng' => null,
                'map_zoom' => 10,
            ]);
        }
    }
}
