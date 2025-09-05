<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province; // Assuming you have models for these tables
use App\Models\District;
use App\Models\Municipality;

class DistrictMunicipalityController extends Controller
{
    public function add()
    {
        $provinces = Province::all();
        $districts = District::all();
        $municipalities = Municipality::all();

        return view('supreme.district.add', compact('provinces', 'districts', 'municipalities'));
    }
}
