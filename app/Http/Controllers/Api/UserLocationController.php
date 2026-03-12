<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserLocation;

class UserLocationController extends Controller
{
    // Update or insert user location
    public function update(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users_temp,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $location = UserLocation::updateOrCreate(
            ['user_id' => $request->user_id],
            ['latitude' => $request->latitude, 'longitude' => $request->longitude]
        );

        return response()->json([
            'success' => true,
            'location' => $location
        ]);
    }

    // Get location for a specific user
    public function get($userId)
    {
        $location = UserLocation::where('user_id', $userId)->first();

        if (!$location) {
            return response()->json(['message' => 'Location not found'], 404);
        }

        return response()->json($location);
    }

    // Get all user locations
    public function index()
    {
        $locations = UserLocation::with('user')->get();
        return response()->json($locations);
    }
}