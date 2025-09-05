<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Province;
use App\Models\District;
use App\Models\Municipality;
use App\Models\Ward;

class districtProvinceWardController extends Controller
{
    public function saveData()
    {
        // Load JSON file from storage
        $jsonContent = Storage::get('public/district.json');
        $data = json_decode($jsonContent, true); // Convert JSON string to PHP array

        // Iterate through provinces
        foreach ($data as $provinceData) {
            // Save province
            $province = Province::updateOrCreate(
                ['id' => $provinceData['id']], // Unique identifier
                [
                    'name' => $provinceData['name'],
                    'area_sq_km' => $provinceData['area_sq_km'],
                    'website' => $provinceData['website'],
                    'headquarter' => $provinceData['headquarter']
                ]
            );

            // Iterate through districts in the province
            foreach ($provinceData['districts'] as $districtData) {
                // Save district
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

                // Iterate through municipalities in the district
                foreach ($districtData['municipalities'] as $municipalityData) {
                    // Save municipality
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

                    // Iterate through wards in the municipality
                    foreach ($municipalityData['wards'] as $wardNumber) {
                        // Save ward
                        Ward::updateOrCreate(
                            ['municipality_id' => $municipality->id, 'ward_number' => $wardNumber],
                            []
                        );
                    }
                }
            }
        }

        return response()->json(['message' => 'Data saved successfully'], 200);
    }
}


