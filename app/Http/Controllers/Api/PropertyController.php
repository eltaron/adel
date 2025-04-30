<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $properties = Property::with(['city', 'region', 'owner'])
            ->where('owner_id', $user->id)
            ->get();

        return response()->json(['properties' => $properties]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:apartment,floor,villa,office,shop,warehouse,land,other',
            'floors_count' => 'required|integer|min:1',
            'usage_type' => 'required|in:residential,commercial',
            'owner_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $property = Property::create($validator);
        return response()->json([
            'message' => 'Property created successfully',
            'property' => $property,
        ], 201);
    }

    public function show(Request $request, Property $property)
    {
        if ($property->owner_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $property->load(['city', 'region', 'owner']);
        return response()->json(['property' => $property]);
    }

    public function update(Request $request, Property $property)
    {
        if ($property->owner_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'sometimes|in:apartment,floor,villa,office,shop,warehouse,land,other',
            'usage_type' => 'sometimes|in:residential,commercial',
            'is_families_only' => 'sometimes|boolean',
            'floors_count' => 'sometimes|integer|min:1',
            'electricity_meter_number' => 'nullable|string|max:50',
            'water_meter_number' => 'nullable|string|max:50',
            'city_id' => 'sometimes|exists:cities,id',
            'region_id' => 'sometimes|exists:regions,id',
            'postal_code' => 'sometimes|string|max:20',
            'building_number' => 'sometimes|string|max:20',
            'additional_number' => 'nullable|string|max:20',
            'address' => 'sometimes|string|max:255',
            'area' => 'sometimes|numeric|min:0',
            'deed_number' => 'nullable|string|max:50',
            'deed_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $propertyData = $request->except('deed_file');

        if ($request->hasFile('deed_file')) {
            if ($property->deed_file) {
                Storage::disk('public')->delete($property->deed_file);
            }
            $path = $request->file('deed_file')->store('deeds', 'public');
            $propertyData['deed_file'] = $path;
        }

        $property->update($propertyData);
        $property->load(['city', 'region']);

        return response()->json([
            'message' => 'Property updated successfully',
            'property' => $property,
        ]);
    }

    public function destroy(Request $request, Property $property)
    {
        if ($property->owner_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($property->deed_file) {
            Storage::disk('public')->delete($property->deed_file);
        }

        $property->delete();

        return response()->json([
            'message' => 'Property deleted successfully',
        ]);
    }
}
