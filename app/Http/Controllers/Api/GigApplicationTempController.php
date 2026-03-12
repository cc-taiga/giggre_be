<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GigApplicationTemp;
use App\Models\PostedGigTemp;
use Illuminate\Support\Facades\DB;

class GigApplicationTempController extends Controller
{
    private function getSkillLevel($count)
    {
        if ($count >= 120)
            return 5;
        if ($count >= 100)
            return 4;
        if ($count >= 50)
            return 3;
        if ($count >= 30)
            return 2;
        if ($count >= 1)
            return 1;
        return 0;
    }
    // Worker applies to a gig
    // public function store(Request $request)
    // {
    //     $application = GigApplicationTemp::create([
    //         'gig_id' => $request->gig_id,
    //         'user_id' => $request->user_id,
    //         'position_applied' => $request->position_applied
    //     ]);

    //     return response()->json([
    //         'message' => 'Applied successfully',
    //         'application' => $application
    //     ]);
    // }
    public function store(Request $request)
    {
        $request->validate([
            'gig_id' => 'required|integer',
            'user_id' => 'required|integer',
            'position_applied' => 'required|string'
        ]);

        // Get gig
        $gig = PostedGigTemp::findOrFail($request->gig_id);
        // 🔥 DEBUG (optional, test first)
        // return response()->json([$gig->user_id, $request->user_id]);
        // Prevent host from applying to their own gig
        if ($gig->user_id == $request->user_id) {
            return response()->json([
                'message' => 'You cannot apply to your own gig'
            ], 403);
        }

        // Prevent duplicate application to the same gig
        $alreadyApplied = GigApplicationTemp::where('gig_id', $request->gig_id)
            ->where('user_id', $request->user_id)
            ->exists();

        if ($alreadyApplied) {
            return response()->json([
                'message' => 'You have already applied to this gig'
            ], 409);
        }

        // Create application
        $application = GigApplicationTemp::create([
            'gig_id' => $request->gig_id,
            'user_id' => $request->user_id,
            'position_applied' => $request->position_applied
        ]);

        return response()->json([
            'message' => 'Applied successfully',
            'application' => $application
        ]);
    }

    // List all applications (for admin/host)
    public function index()
    {
        return GigApplicationTemp::with(['worker', 'gig'])->get();
    }
    // public function accept($id)
    // {
    //     $application = GigApplicationTemp::find($id);

    //     if (!$application) {
    //         return response()->json(['message' => 'Application not found'], 404);
    //     }

    //     $application->status = 'accepted';
    //     $application->save();

    //     return response()->json([
    //         'message' => 'Applicant accepted',
    //         'application' => $application
    //     ]);
    // }
    // Database locks during update:
    // Only one finishes first.
    public function accept($id)
    {
        return DB::transaction(function () use ($id) {

            $application = GigApplicationTemp::find($id);

            if (!$application) {
                return response()->json(['message' => 'Application not found'], 404);
            }

            $application->update(['status' => 'accepted']);

            GigApplicationTemp::where('gig_id', $application->gig_id)
                ->where('id', '!=', $application->id)
                ->update(['status' => 'rejected']);

            return response()->json([
                'message' => 'Applicant accepted, others rejected',
                'application' => $application
            ]);
        });
    }
    // Worker current gig
    public function myCurrentGig($userId)
    {
        $application = GigApplicationTemp::with(['gig', 'gig.host:id,name'])
            ->where('user_id', $userId)
            ->where('status', 'accepted')
            ->first();

        if (!$application) {
            return response()->json(['message' => 'No current gig'], 404);
        }

        return response()->json($application);
    }

    // public function updateProgress(Request $request, $id)
    // {
    //     $request->validate([
    //         'progress' => 'required|string'
    //     ]);

    //     $application = GigApplicationTemp::findOrFail($id);

    //     $application->update([
    //         'progress' => $request->progress
    //     ]);

    //     return response()->json($application);
    // }
    // public function updateProgress(Request $request, $id)
    // {
    //     $request->validate([
    //         'progress' => 'nullable|integer|min:0|max:4'
    //     ]);

    //     $application = GigApplicationTemp::findOrFail($id);

    //     if ($request->has('progress')) {
    //         $application->update([
    //             'progress' => $request->progress
    //         ]);
    //     }

    //     return response()->json($application);
    // }
    // public function updateProgress(Request $request, $id)
    // {
    //     $request->validate([
    //         'progress' => 'nullable|integer|min:0|max:4'
    //     ]);

    //     $application = GigApplicationTemp::findOrFail($id);

    //     if ($request->has('progress')) {

    //         $progress = $request->progress;

    //         $application->progress = $progress;

    //         // auto complete when last step
    //         if ($progress == 4) {
    //             $application->status = 'completed'; // add this column if not yet
    //             $application->completed_at = now(); // optional (recommended)
    //         }

    //         $application->save();
    //     }

    //     return response()->json($application);
    // }
    public function updateProgress(Request $request, $id)
    {
        $request->validate([
            'progress' => 'nullable|integer|min:0|max:4'
        ]);

        // Find the application
        $application = \App\Models\GigApplicationTemp::findOrFail($id);

        if ($request->has('progress')) {
            $progress = $request->progress;

            $application->progress = $progress;

            // Auto-complete if last step
            if ($progress == 4) {
                $application->status = 'completed';
                $application->completed_at = now();

                // ===== Update worker skills here =====
                $user = $application->worker;

                if ($user) {
                    // Get completed gigs count per skill
                    $skillsRaw = $user->applications()
                        ->select('position_applied', DB::raw('COUNT(*) as completed_count'))
                        ->where('status', 'completed')
                        ->groupBy('position_applied')
                        ->get();

                    // Build skills array with levels
                    $skillsArray = $skillsRaw->map(function ($item) {
                        return [
                            'name' => $item->position_applied,
                            'completed_count' => $item->completed_count,
                            'level' => $this->getSkillLevel($item->completed_count),
                        ];
                    })->toArray();

                    // Save to user profile (skills column)
                    $user->update(['skills' => $skillsArray]);
                }
            }

            $application->save();
        }

        return response()->json($application);
    }



}
