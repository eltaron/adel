<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('region')->get();
        return response()->json(['cities' => $cities]);
    }

    public function show(City $city)
    {
        $city->load('region');
        return response()->json(['city' => $city]);
    }
}
