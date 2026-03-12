<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GigMessage;

class GigMessageController extends Controller
{
    // GET /api/gig-messages/{gigId}?user_id=X
    public function index($gigId)
    {
        $messages = GigMessage::with('sender:id,name')
            ->where('gig_id', $gigId)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    // POST /api/gig-messages
    public function store(Request $request)
    {
        $request->validate([
            'gig_id'    => 'required|integer',
            'sender_id' => 'required|integer',
            'message'   => 'required|string|max:1000',
        ]);

        $msg = GigMessage::create([
            'gig_id'    => $request->gig_id,
            'sender_id' => $request->sender_id,
            'message'   => $request->message,
        ]);

        return response()->json($msg->load('sender:id,name'), 201);
    }
}