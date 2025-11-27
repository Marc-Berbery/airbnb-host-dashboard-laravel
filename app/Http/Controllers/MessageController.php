<?php
namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class MessageController extends Controller
{
    // Fetch all conversations for the owner
    public function index()
    {
        $ownerId = Auth::id(); // Replace with the actual owner ID
        $conversations = Conversation::where('owner_id', $ownerId)
            ->with('client')
            ->paginate(10); // Fetch 10 conversations per page
    
        return view('messages.index', compact('conversations'));
    }
    

    // Fetch messages for a specific conversation
    public function show($conversationId)
    {
        $conversation = Conversation::with('messages')->findOrFail($conversationId);

        return view('messages.show', compact('conversation'));
    }

    // Store a new message in a conversation
    public function store(Request $request, $conversationId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $conversation = Conversation::findOrFail($conversationId);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(), // Replace with actual sender ID (e.g., logged-in user)
            'message' => $request->message,
        ]);

        return redirect()->route('messages.show', $conversation->id);
    }
}
