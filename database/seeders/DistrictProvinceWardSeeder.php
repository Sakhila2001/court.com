<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Province;
use App\Models\District;
use App\Models\Municipality;
use App\Models\Ward;

class DistrictProvinceWardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $jsonContent = Storage::get('public/district.json');
        $data = json_decode($jsonContent, true);

        foreach ($data as $provinceData) {
            $province = Province::updateOrCreate(
                ['id' => $provinceData['id']], // Unique identifier
                [
                    'name' => $provinceData['name'],
                    'area_sq_km' => $provinceData['area_sq_km'],
                    'website' => $provinceData['website'],
                    'headquarter' => $provinceData['headquarter']
                ]
            );

            foreach ($provinceData['districts'] as $districtData) {
                $district = District::updateOrCreate(
                    ['id' => $districtData['id']], // Unique identifier
                    [
                        'province_id' => $province->id,
                        'name' => $districtData['name'],
                        'area_sq_km' => $districtData['area_sq_km'],
                        'website' => $districtData['website'],
                        'headquarter' => $districtData['headquarter']
                    ]
                );

                foreach ($districtData['municipalities'] as $municipalityData) {
                    $municipality = Municipality::updateOrCreate(
                        ['id' => $municipalityData['id']], // Unique identifier
                        [
                            'district_id' => $district->id,
                            'category_id' => $municipalityData['category_id'],
                            'name' => $municipalityData['name'],
                            'area_sq_km' => $municipalityData['area_sq_km'],
                            'website' => $municipalityData['website']
                        ]
                    );

                    foreach ($municipalityData['wards'] as $wardNumber) {
                        Ward::updateOrCreate(
                            ['municipality_id' => $municipality->id, 'ward_number' => $wardNumber],
                            []
                        );
                    }
                }
            }
        }
    }
}