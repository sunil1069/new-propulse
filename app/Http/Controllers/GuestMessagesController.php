<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\User;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Booking\Booking;
use Auth;

class GuestMessagesController extends Controller
{
    // public function messages(){     
	
	// 	return view('landing-pages.messages');
	// }




public function index()
{
    $customer = Auth::guard('customer')->user();
    $customerId = $customer->id;

    $activeUsers = User::where('last_seen', '>=', now()->subMinutes(2))->get();
  //  dd($activeUsers);
    $bookings = Booking::with('property.user')
        ->where('guest_id', $customerId)
        ->latest()
        ->get()
        ->filter(fn($b) => $b->property && $b->property->user);

    $contacts = $bookings
        ->unique('property.user_id')
        ->map(function ($booking) use ($customerId) {

            $admin = $booking->property->user;

            $conversation = Conversation::whereHas('participants', function ($q) use ($customerId) {
                    $q->where('user_id', $customerId)->where('role', 'guest');
                })
                ->whereHas('participants', function ($q) use ($admin) {
                    $q->where('user_id', $admin->id)->where('role', 'host');
                })
                ->first();

            $lastMessage = optional(
                $conversation?->messages()->latest('sent_at')->first()
            );

            $unreadCount = $conversation
                ? $conversation->messages()
                    ->whereNull('read_at')
                    ->where('sender_type', 'user')
                    ->count()
                : 0;

            return (object)[
                'user'          => $admin,
                'booking_id'    => $booking->id,
                'conversation'  => $conversation,
                'last_message'  => $lastMessage->body ?? null,
                'last_time'     => $lastMessage?->sent_at,
                'unread_count'  => $unreadCount,
            ];
        })
        ->sortByDesc('last_time')
        ->values();
        $allChats = $contacts->filter(fn($c) => $c->last_message !== null)->values();
        $unreadChats = $contacts->filter(fn($c) => $c->unread_count > 0)->values();

$activeChat = $contacts->sortByDesc(fn($c) => $c->last_time)->first();
    // Load messages for active chat
   $messages = collect();
     
    if ($activeChat && $activeChat->conversation) {
        $messages = $activeChat->conversation
            ->messages()
            ->orderBy('sent_at', 'ASC')
            ->get();
   }
      // dd($messages);
   // dd($messages);
   $totalUnreadMessages = $contacts->sum('unread_count');
   $socketUrl = env('SOCKET_IO_URL', config('app.url'));
    return view('landing-pages.messages', compact(
        'allChats',
        'contacts',       // send full contacts list
        'activeChat',     // send active chat info
        'messages',       // send messages for active chat
        'activeUsers',
        'unreadChats',    // online users
        'totalUnreadMessages',
        'socketUrl'
    ));
}




public function sendMessage(Request $request)
{
    $bookingId = $request->booking_id;
    $customerId = auth('customer')->id();   
    $hostId     = $request->user_id;       
    
    
    $conversation = Conversation::where('booking_id', $bookingId)
        ->whereHas('participants', fn ($q) =>
            $q->where('user_id', $customerId)->where('role', 'guest')
        )
        ->whereHas('participants', fn ($q) =>
            $q->where('user_id', $hostId)->where('role', 'host')
        )
        ->first();


    if (!$conversation) {
        $conversation = Conversation::create([
            'booking_id' => $bookingId,
            'created_by' => $hostId,
            'type'       => 'post_booking',
            'status'     => 'open',
        ]);

        ConversationParticipant::insert([
            [
                'conversation_id' => $conversation->id,
                'user_id' => $customerId,
                'role' => 'guest',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'conversation_id' => $conversation->id,
                'user_id' => $hostId,
                'role' => 'host',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }


    $filePath = null;
    $type = 'text';

    if ($request->hasFile('attachment')) {
        $filePath = $request->file('attachment')->store('chat_files', 'public');
        $type = 'file';
    }

  
 $message = Message::create([
    'conversation_id' => $conversation->id,
    'sender_id'       => $customerId,
    'sender_type'     => 'customer',
    'body'            => $request->message ?? '',
    'attachment'      => $filePath,
    'original_name'   => $request->hasFile('attachment')
                            ? $request->file('attachment')->getClientOriginalName()
                            : null,
    'message_type'    => $type,
    'sent_at'         => now(),
]);

 
    $conversation->update([
        'last_message_id' => $message->id,
        'last_message_at' => now(),
    ]);

return response()->json([
    'id'          => $message->id,
    'conversation_id' => $conversation->id,
    'status'      => 'success',
    'user_id'     => $hostId,
    'type'        => $type,
    'sender_type' => 'customer',
    'message'     => $request->message,
    'file_url'    => $filePath ? asset('storage/' . $filePath) : null,
    'file_name'   => $message->original_name, 
    'extension'   => $filePath
        ? strtolower(pathinfo($filePath, PATHINFO_EXTENSION))
        : null,
    'time'        => now()->format('h:i A'),
]);
}



public function history(Request $request, $userId)
{
    $customerId = auth('customer')->id();
    $bookingId = $request->query('booking_id');

    $conversation = Conversation::where('booking_id', $bookingId)
        ->whereHas('participants', function ($q) use ($customerId) {
            $q->where('user_id', $customerId)->where('role', 'guest');
        })
        ->whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', $userId)->where('role', 'host');
        })
        ->first();

    $user = User::find($userId);

    if (!$conversation) {
        return response()->json([
            'user' => $user,
            'messages' => [],
            'conversation_id' => null,
            'is_online' => $user?->isOnline(),
            'last_seen' => $user?->last_seen,
        ]);
    }

    // Fetch messages
    $messages = Message::where('conversation_id', $conversation->id)
        ->orderBy('sent_at', 'ASC')
        ->get();
   // dd($messages);
    $hostIds = $messages->where('sender_type', 'user')->pluck('sender_id')->unique();
    $hosts = User::whereIn('id', $hostIds)->get()->keyBy('id');
   
    $formattedMessages = $messages->map(function ($msg) use ($customerId) {
        return [
            'id'            => $msg->id,
            'body'          => $msg->body,
            'attachment'    => $msg->attachment
                ? asset('storage/' . $msg->attachment)
                : null,
            'original_name' => $msg->original_name, // ✅ REQUIRED
            'message_type'  => $msg->message_type,
            'sender_id'     => $msg->sender_id,
            'sender_type'   => $msg->sender_type,
            'is_me'         => $msg->sender_type === 'customer'
                                && $msg->sender_id == $customerId,
            'sent_at'       => optional($msg->sent_at)->format('h:i A'),
        ];
    });
    // ----------------------------

    return response()->json([
        'user' => $user,
        'is_online' => $user?->isOnline(),
        'last_seen' => $user?->last_seen,
        'conversation_id' => $conversation->id,
        'messages' => $formattedMessages,
    ]);
}


public function newMessages(User $user, Request $request)
{
    $customerId = auth('customer')->id();
    $afterId = $request->get('after_id');
    $bookingId = $request->query('booking_id');

    $conversationQuery = Conversation::whereHas('participants', function ($q) use ($customerId) {
            $q->where('user_id', $customerId)->where('role', 'guest');
        })
        ->whereHas('participants', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('role', 'host');
        });

    if ($bookingId) {
        $conversationQuery->where('booking_id', $bookingId);
    }

    $conversation = $conversationQuery->first();

    if (!$conversation) {
        return response()->json([]);
    }

    $query = $conversation->messages()->orderBy('id');

    if ($afterId) {
        $query->where('id', '>', $afterId);
    }

    $messages = $query->get()->map(function ($msg) use ($customerId) {
        $attachment = $msg->attachment
            ? asset('storage/' . $msg->attachment)
            : null;

        return [
            'id'            => $msg->id,
            'body'          => $msg->body,
            'attachment'    => $attachment,
            'original_name' => $msg->original_name,
            'message_type'  => $msg->message_type,
            'sender_id'     => $msg->sender_id,
            'sender_type'   => $msg->sender_type,
            'is_me'         => $msg->sender_type === 'customer' && $msg->sender_id == $customerId,
            'sent_at'       => optional($msg->sent_at)->format('h:i A'),
        ];
    });

    return response()->json([
        'conversation_id' => $conversation->id,
        'messages' => $messages,
    ]);
}










}
