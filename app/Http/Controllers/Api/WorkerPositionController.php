<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkerPosition;
use Illuminate\Http\Request;

class WorkerPositionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search'); // get ?search= query param

        $query = WorkerPosition::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        return $query->get(); // returns JSON list of matching skills
    }
}