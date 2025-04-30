<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::all();
        return response()->json(['regions' => $regions]);
    }

    public function show(Region $region)
    {
        return response()->json(['region' => $region]);
    }

    public function cities(Region $region)
    {
        $cities = $region->cities;
        return response()->json(['cities' => $cities]);
    }
}
