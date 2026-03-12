<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GigWorkerFavorite;

class GigWorkerFavoriteController extends Controller
{
    // Add a worker to favorites
    public function store(Request $request)
    {
        $request->validate([
            'host_id' => 'required|exists:users_temp,id',
            'worker_id' => 'required|exists:users_temp,id',
        ]);

        $favorite = GigWorkerFavorite::firstOrCreate([
            'host_id' => $request->host_id,
            'worker_id' => $request->worker_id,
        ]);

        return response()->json([
            'message' => 'Worker favorited',
            'favorite' => $favorite
        ]);
    }

    // Remove a worker from favorites
    public function destroy(Request $request)
    {
        $request->validate([
            'host_id' => 'required|exists:users_temp,id',
            'worker_id' => 'required|exists:users_temp,id',
        ]);

        GigWorkerFavorite::where([
            'host_id' => $request->host_id,
            'worker_id' => $request->worker_id
        ])->delete();

        return response()->json(['message' => 'Worker removed from favorites']);
    }

    // List all favorited workers by a host
    public function index($hostId)
    {
        $favorites = GigWorkerFavorite::where('host_id', $hostId)
            ->with('worker') // Include worker details
            ->get();

        return response()->json($favorites);
    }
}