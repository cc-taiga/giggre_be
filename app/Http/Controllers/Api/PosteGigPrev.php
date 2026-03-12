<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostedGigTemp;
use Illuminate\Support\Facades\DB;

class PostedGigTempController extends Controller
{
    private function getSkillLevel($count)
    {
        if ($count >= 120) return 5;
        if ($count >= 100) return 4;
        if ($count >= 50)  return 3;
        if ($count >= 30)  return 2;
        if ($count >= 1)   return 1;
        return 0;
    }

    public function store(Request $request)
    {
        $gig = PostedGigTemp::create([
            'user_id'             => $request->user_id,
            'post_title'          => $request->post_title,
            'post_message'        => $request->post_message,
            'position_needed'     => $request->position_needed,
            'slots'               => $request->slots ?? 1,
            'payment_amount'      => $request->payment_amount,
            'location'            => $request->location,
            'category'            => $request->category,
            'scheduled_date'      => $request->scheduled_date,
            'type'                => $request->type ?? 'open',
            'offered_to_user_id'  => $request->offered_to_user_id,
            'required_level'      => $request->required_level ?? 0,
            'latitude'            => $request->latitude ?? null,
            'longitude'           => $request->longitude ?? null,
            'required_level_min'  => $request->required_level_min,
            'required_level_max'  => $request->required_level_max,
        ]);

        return response()->json(['message' => 'Gig posted', 'gig' => $gig]);
    }

    public function index(Request $request)
    {
        $hostId   = $request->host_id;
        $workerId = $request->worker_id;

        $query = PostedGigTemp::with(['host', 'applications.worker'])
            ->whereDoesntHave('applications', function ($q) {
                $q->where('status', 'completed');
            });

        if ($hostId) {
            $query->where('user_id', $hostId);
        }

        // If fetching for a worker, show:
        //   (a) open gigs not exclusively offered to someone else, OR
        //   (b) gigs offered directly to this worker
        if ($workerId) {
            $query->where(function ($q) use ($workerId) {
                $q->whereNull('offered_to_user_id')           // open to all
                  ->orWhere('offered_to_user_id', $workerId); // offered to this worker
            });
        }

        $gigs = $query->get();

        if ($workerId) {
            $user = \App\Models\UserTemp::find($workerId);

            $workerSkills = [];
            if ($user && !empty($user->skills)) {
                foreach ($user->skills as $skill) {
                    if (!empty($skill['name'])) {
                        $workerSkills[strtolower(trim($skill['name']))] = $skill['level'] ?? 0;
                    }
                }
            }

            foreach ($gigs as $gig) {
                $skillName   = strtolower(trim($gig->position_needed ?? ''));
                $workerLevel = $workerSkills[$skillName] ?? 0;

                $min = $gig->required_level_min ?? 0;
                $max = $gig->required_level_max ?? 5;

                $gig->qualified    = $workerLevel >= $min && $workerLevel <= $max;
                $gig->worker_level = $workerLevel;

                // Tag offered gigs
                $gig->is_offered   = !is_null($gig->offered_to_user_id)
                                     && (int)$gig->offered_to_user_id === (int)$workerId;
            }
        }

        return $gigs;
    }

    public function myGigs(Request $request)
    {
        $query = PostedGigTemp::with(['host', 'applications.worker']);
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        return $query->get();
    }

    public function show($id)
    {
        $gig = PostedGigTemp::with(['host', 'applications.worker'])->find($id);
        if (!$gig) {
            return response()->json(['message' => 'Gig not found'], 404);
        }
        return response()->json($gig);
    }
}