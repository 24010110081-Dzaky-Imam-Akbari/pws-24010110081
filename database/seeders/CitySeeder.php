<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\City;
use App\Models\Province;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        // cari province_id lewat kode provinsi, bukan angka ID langsung
        $province = Province::where('code', 'SUMSEL')->firstOrFail();

        City::create([
            'province_id' => $province->id,
            'code' => '16.01',
            'name' => 'Kabupaten Ogan Komering Ulu'
        ]);
        City::create([
            'province_id' => $province->id,
            'code' => '16.02',
            'name' => 'Kabupaten Ogan Komering Ilir'
        ]);
        City::create([
            'province_id' => $province->id,
            'code' => '16.03',
            'name' => 'Kabupaten Muara Enim'
        ]);
        City::create([
            'province_id' => $province->id,
            'code' => '16.04',
            'name' => 'Kabupaten Lahat'
        ]);
    }
}
