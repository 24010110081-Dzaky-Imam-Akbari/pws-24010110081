<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '16.01' => [ // Ogan Komering Ulu
                ['16.01.13', 'Baturaja Barat'],
                ['16.01.14', 'Baturaja Timur'],
            ],
            '16.02' => [ // Ogan Komering Ilir
                ['16.02.03', 'Pedamaran'],
                ['16.02.05', 'Kayu Agung'],
            ],
            '16.03' => [ // Muara Enim
                ['16.03.01', 'Tanjung Agung'],
                ['16.03.02', 'Muara Enim'],
            ],
            '16.04' => [ // Lahat
                ['16.04.01', 'Tanjung Sakti Pumi'],
                ['16.04.10', 'Lahat'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as [$code, $name]) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $code,
                    'name' => $name,
                ]);
            }
        }
    }
}