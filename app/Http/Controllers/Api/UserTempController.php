<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserTemp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UserTempController extends Controller
{
    /* ======================
   Skill Level Calculator
====================== */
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
    public function login(Request $request)
    {
        $user = UserTemp::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'message' => 'Login successful',
            'user' => $user
        ]);
    }

    // Register a new user
    public function register(Request $request)
    {
        $user = UserTemp::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile_picture' => $request->profile_picture,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'message' => 'User created',
            'user' => $user
        ]);
    }

    // Get user with posted gigs and applications
    public function getUser($id)
    {
        $user = UserTemp::with(['postedGigs', 'applications.gig'])->find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($user);
    }

    // List all users
    public function index()
    {
        return UserTemp::with(['postedGigs', 'applications.gig'])->get();
    }

    public function gigHistory($userId)
    {
        // Fetch user with applications and related gig details
        $user = UserTemp::with(['applications.gig'])->find($userId);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'gig_history' => $user->applications->map(function ($app) {
                return [
                    'application_id' => $app->id,
                    'gig_id' => $app->gig_id,
                    'gig_title' => $app->gig->post_title ?? null,
                    'position_applied' => $app->position_applied,
                    'status' => $app->status,
                    'progress' => $app->progress,
                    'applied_at' => $app->created_at,
                ];
            })
        ]);
    }

    public function hostGigHistory($userId)
    {
        $user = UserTemp::with(['postedGigs.applications.worker'])->find($userId);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                // 'email' => $user->email,
            ],

            'gig_history' => $user->postedGigs->map(function ($gig) {

                return [
                    'gig_id' => $gig->id,
                    'gig_title' => $gig->post_title,
                    'position_needed' => $gig->position_needed,
                    // 'slots' => $gig->slots,
    
                    // ALL applicants with status + progress
                    'applications' => $gig->applications->map(function ($app) {
                        return [
                            'application_id' => $app->id,
                            'worker_id' => $app->worker?->id,
                            'worker_name' => $app->worker?->name,
                            'email' => $app->worker?->email,
                            'phone' => $app->worker?->phone,
                            'status' => $app->status,
                            'progress' => $app->progress ?? 0,
                            'applied_at' => $app->created_at,
                        ];
                    }),
                ];
            })
        ]);
    }


    public function update(Request $request, $id)
    {
        $user = UserTemp::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $data = [
            'name' => $request->name ?? $user->name,
            'phone' => $request->phone ?? $user->phone,
        ];

        if ($request->hasFile('profile_picture')) {
            // Store file and keep relative path only
            $path = $request->file('profile_picture')
                ->store('profile_pictures', 'public'); // relative path

            $data['profile_picture'] = $path; // store relative path
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }
    public function profile($id)
    {
        $user = UserTemp::with(['postedGigs', 'applications.gig'])->find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        /* ======================
           Worker Stats
        ====================== */
        $workedCount = $user->applications()
            ->where('status', 'completed')
            ->count();

        $lastWorked = $user->applications()
            ->where('status', 'completed')
            ->latest()
            ->with('gig')
            ->first();

        /* ======================
           Host Stats
        ====================== */
        $postedCount = $user->postedGigs()->count();

        $finishedCount = $user->postedGigs()
            ->whereHas('applications', function ($q) {
                $q->where('status', 'completed');
            })->count();

        $lastCompletedGig = $user->postedGigs()
            ->whereHas('applications', function ($q) {
                $q->where('status', 'completed');
            })
            ->latest()
            ->first();
        /* =================
           Worker Skills
        ================== */

        // $skillsRaw = $user->applications()
        //     ->select(
        //         'position_applied',
        //         DB::raw('COUNT(*) as completed_count')
        //     )
        //     ->where('status', 'completed')
        //     ->groupBy('position_applied')
        //     ->get();

        // $skills = $skillsRaw->map(function ($item) {
        //     return [
        //         'name' => $item->position_applied,
        //         'completed_count' => $item->completed_count,
        //         'level' => $this->getSkillLevel($item->completed_count),
        //     ];
        // })
        //     ->sortByDesc('level')
        //     ->values();
        // Skills from completed gigs
        $skillsRaw = $user->applications()
            ->select(
                'position_applied',
                DB::raw('COUNT(*) as completed_count')
            )
            ->where('status', 'completed')
            ->groupBy('position_applied')
            ->get();

        $calculatedSkills = $skillsRaw->map(function ($item) {
            return [
                'name' => $item->position_applied,
                'completed_count' => $item->completed_count,
                'level' => $this->getSkillLevel($item->completed_count),
                'verified' => 1, // calculated from gigs → verified
            ];
        });

        // Skills stored manually in DB
        $storedSkills = collect($user->skills ?? [])->map(function ($item) {
            $level = isset($item['level']) ? $item['level'] : 0;  // assign default 0 if not set
            return [
                'name' => $item['name'],
                'completed_count' => $item['completed_count'] ?? 0,
                'level' => $item['level'] ?? 0,
                // 'verified' => $item['verified'] ?? 0,
                'verified' => $level >= 1 ? 1 : ($item['verified'] ?? 0), // auto-verify if level >= 1
            ];
        });

        // Merge and remove duplicates (keep highest level)
        $skills = $storedSkills->merge($calculatedSkills)
            ->groupBy('name')
            ->map(function ($group) {
                return collect($group)->sortByDesc('level')->first();
            })
            ->sortByDesc('level')
            ->values();
        /* ======================
            Worker Skills
        ====================== */

        // Skills from completed gigs → verified
        //     $verifiedSkills = $user->applications()
        //         ->where('status', 'completed')
        //         ->pluck('position_applied')
        //         ->unique()
        //         ->map(fn($position) => [
        //             'name' => $position,
        //             'verified' => 1,
        //         ]);

        //     // Skills manually added → not verified
        //     $manualSkills = $user->skills ?? [];
        //     $manualSkills = collect($manualSkills)
        //         ->map(fn($skill) => [
        //             'name' => $skill['name'],
        //             'verified' => 0,
        //         ]);

        //     // Merge both
        //     $skills = $verifiedSkills->merge($manualSkills)->values();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'profile_picture' => $user->profile_picture,
            ],
            'worker_stats' => [
                'worked_count' => $workedCount ?? 0,
                'last_worked_gig' => $lastWorked?->gig?->position_needed ?? null,
            ],
            'host_stats' => [
                'posted_count' => $postedCount ?? 0,
                'finished_count' => $finishedCount ?? 0,
                'last_completed_gig' => $lastCompletedGig?->position_needed ?? null,
            ],
            'skills' => $skills,
        ]);
    }
    public function addSkill(Request $request, $userId)
    {
        $request->validate([
            'skill' => 'required|string|max:255',
        ]);

        $user = UserTemp::find($userId);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $skills = $user->skills ?? []; // get existing skills
        $skills[] = [
            'name' => $request->skill,
            'verified' => 0, // manually added → not verified
        ];

        $user->skills = $skills;
        $user->save();

        return response()->json(['message' => 'Skill added', 'skills' => $skills]);
    }

}
