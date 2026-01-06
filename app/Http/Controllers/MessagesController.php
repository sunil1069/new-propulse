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
use App\Models\ChatContact; 
use Illuminate\Support\Facades\DB;
use App\Models\Booking\Booking;
use Auth;

class MessagesController extends Controller
{
   
public function index()
{
    $authId = auth()->id();
    $authUser = Auth::guard('web')->user();
    $isAdmin = $authUser->id == 1;
   
    if ($authUser) {
    
      $activeUsers = Customer::whereNotNull('last_seen')
        ->where('id', '!=', auth()->id())
        ->get()
        ->filter(fn ($c) => $c->isOnline());
    }
       // dd($activeUsers);die;
    //  echo '<pre>';print_r($activeUsers);die;
    $bookings = Booking::with(['guest', 'property'])
    ->whereNotNull('guest_id')
    ->where('guest_id', '!=', $authId) // don't include yourself as guest
    ->whereHas('property', function ($q) use ($authId) {
        $q->where('user_id', $authId); // property belongs to this host
    })
    ->get();
    //echo "<pre/>"; print_r($bookings->toArray()); die;


    $uniqueBookings = $bookings
    ->sortByDesc('created_at')   
    ->unique('guest_id')        
    ->values();                 
    $contacts = $uniqueBookings->map(function ($booking) use ($authId) {

    $customer = $booking->guest;
    if (!$customer) return null; 

    $otherUserId = $customer->id;

   $conversation = Conversation::whereHas('participants', function ($q) use ($authId) {
        $q->where('user_id', $authId)
          ->where('role', 'host');   
    })
    ->whereHas('participants', function ($q) use ($otherUserId) {
        $q->where('user_id', $otherUserId)
          ->where('role', 'guest');  
    })
    ->first();

    $lastMessage = "No messages yet";
    $lastMessageTime = null;

    if ($conversation) {
        $lastMessageRecord = Message::where('conversation_id', $conversation->id)
            ->orderBy('sent_at', 'DESC')
            ->first();

        if ($lastMessageRecord) {
            $lastMessage = $lastMessageRecord->body ?? "Attachment";
            $lastMessageTime = $lastMessageRecord->sent_at;
        }
    }

    return (object)[
        'user'         => $customer,        
        'booking_id'   => $booking->id,
        'property_id'  => $booking->property_id,
        'last_message' => $lastMessage,
        'last_time'    => $lastMessageTime,
    ];
    })->filter()->values(); 

    $contacts = $contacts->sortByDesc(fn($item) => $item->last_time)->values();
     $chats = $contacts->filter(fn($c) => $c->last_message && $c->last_message !== "No messages yet")->values();

    $activeChat = $chats->first() ?? $contacts->first();
    $activeChatIsOnline = false;
    $activeChatLastSeen = null;

    if ($activeChat && $activeChat->user) {
        $activeChatIsOnline = $activeChat->user->isOnline();
        $activeChatLastSeen = $activeChat->user->last_seen;
    }
   

    $messages = collect();
    if ($activeChat) {
      $conversation = Conversation::whereHas('participants', function ($q) use ($authId) {
        $q->where('user_id', $authId)
          ->where('role', 'host');  
    })
    ->whereHas('participants', function ($q) use ($activeChat) {
        $q->where('user_id', $activeChat->user->id)
          ->where('role', 'guest');  
    })
    ->first();

        if ($conversation) {
            $messages = Message::where('conversation_id', $conversation->id)
                ->orderBy('sent_at', 'ASC')
                ->get();
        }
    }
    //dd($activeChat);
   // dd($conversation->id, $messages->count());
 $chatUserIds = $chats->pluck('user.id')->filter()->unique();

    return view('apps.messages', [
        'contacts'   => $contacts,
        'chats'      => $chats,
        'userCount'  => $contacts->count(),
        'activeChat' => $activeChat,
        'messages'   => $messages,
        'activeUsers' => $activeUsers,
        'activeChatIsOnline'   => $activeChatIsOnline,
        'activeChatLastSeen'   => $activeChatLastSeen,
        'socketUrl' => env('SOCKET_IO_URL', config('app.url')),
    ]);
}


public function sendMessage(Request $request)
{
//dd($request->all());
    $authId = auth()->id();
    $otherId = $request->user_id;
    $bookingId = $request->booking_id;
   
    $conversation = Conversation::where('booking_id', $bookingId)
    ->whereHas('participants', fn ($q) =>
        $q->where('user_id', $authId)->where('role', 'host')
    )
    ->whereHas('participants', fn ($q) =>
        $q->where('user_id', $otherId)->where('role', 'guest')
    )
    ->first();
  //dd($conversation);
   
    if (!$conversation) {
        $conversation = Conversation::create([
            'booking_id' => $bookingId, 
            'created_by' => $authId,
            'type'       => 'post_booking',
            'status'     => 'open'
        ]);

        ConversationParticipant::insert([
            [
                'conversation_id' => $conversation->id,
                'user_id' => $authId,
                'role' => 'host',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'conversation_id' => $conversation->id,
                'user_id' => $otherId,
                'role' => 'guest',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

  
    $filePath = null;
    $type = "text";

    if ($request->hasFile('attachment')) {
        $filePath = $request->file('attachment')->store('chat_files', 'public');
        $type = "file";
    }

   
//     $message = Message::create([
//     'conversation_id' => $conversation->id,
//     'sender_id'       => $authId,
//     'body'            => $request->message ?? "",   
//     'attachment'      => $filePath,               
//     'message_type'    => $type, 
//     'sender_type'     => 'user',                   
//     'sent_at'         => now(),
// ]);
$message = Message::create([
    'conversation_id' => $conversation->id,
    'sender_id'       => $authId, // or customerId
    'sender_type'     => 'user',  // or customer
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
        'user_id'     => $otherId,
        'user_name'   => Customer::find($otherId)->full_name, 
        'type'        => $type,
        'message'     => $request->message,
        'file_name'   => $request->hasFile('attachment') ? $request->file('attachment')->getClientOriginalName() : null,
        'file_url'    => $filePath ? asset('storage/' . $filePath) : null,
        'stored_name' => $filePath ? basename($filePath) : null,
        'extension'   => $filePath ? strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) : null,
        'time'        => now()->format('H:i A')
    ]);
}


public function history($userId)
{
    $authId = auth()->id();

    $conversation = Conversation::whereHas('participants', function ($q) use ($authId) {
            $q->where('user_id', $authId);
        })
        ->whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->first();

    $user =  Customer::find($userId);

        if (!$conversation) {
            return response()->json([
                'user' => $user,
                'messages' => [],
                'conversation_id' => null,
                'is_online' => $user->isOnline(),
                'last_seen' => $user->last_seen,
            ]);
        }

    $messages = Message::where('conversation_id', $conversation->id)
        ->orderBy('sent_at', 'ASC')
        ->get();

    return response()->json([
    'user' => $user,
    'is_online' => $user->isOnline(),
    'last_seen' => $user->last_seen,
    'conversation_id' => $conversation->id,
    'messages' => $messages->map(function ($msg) use ($authId) {

        $attachment = null;

        if ($msg->attachment) {
            $attachment = asset('storage/' . $msg->attachment);
        }

        return [
            'id'            => $msg->id,
            'body'          => $msg->body,
            'attachment'    => $attachment,
            'original_name' => $msg->original_name, 
            'message_type'  => $msg->message_type,
            'sender_id'     => $msg->sender_id,
            'sender_type'   => $msg->sender_type,
            'is_me'         => $msg->sender_id == $authId,
            'sent_at'       => optional($msg->sent_at)->format('h:i A'),
        ];
    }),
]);
}



public function getMessages($userId)
{
 
    $authId = auth()->id();

    $conversation = Conversation::whereHas('participants', function ($q) use ($authId) {
            $q->where('user_id', $authId);
        })
        ->whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->first();

    if (!$conversation) {
        $conversation = Conversation::create([
            'created_by' => $authId,
            'type'       => 'post_booking',
        ]);

        $conversation->participants()->createMany([
            ['user_id' => $authId, 'role' => 'host'],
            ['user_id' => $userId, 'role' => 'guest'],
        ]);
    }

    $messages = Message::where('conversation_id', $conversation->id)
        ->orderBy('sent_at', 'ASC')
        ->get();

    $formatted = $messages->map(function ($msg) use ($authId) {
         return [
        'id'      => $msg->id,
        'message' => $msg->body,
        'attachment' => $msg->attachment ? asset("storage/" . $msg->attachment) : null,
        'message_type' => $msg->message_type,
        'is_me'   => $msg->sender_id == $authId,
        'time'    => \Carbon\Carbon::parse($msg->sent_at)->format('h:i A'),
    ];
    });

    return response()->json([
        'messages' => $formatted,
        'user' => User::find($userId),
    ]);
}



public function bookingDetails($bookingid){

    $selectedBookingData = Booking::with('property', 'guest')->find($bookingid);
    $roomPrice = $selectedBookingData->subtotal_cents / 100;  
    $discount = $roomPrice * 0.15;                 
    $discountedPrice = $roomPrice - $discount;   

    $hostServiceFee = $discountedPrice * 0.03;
    $guestServiceFee = 0;
    $tax = $selectedBookingData->tax_cents / 100;
    //$guestPaid = $discountedPrice + $guestServiceFee + $tax;
    $hostPayout = $discountedPrice - $hostServiceFee;        

    return response()->json([
        'selectedBookingData' => $selectedBookingData,
       // 'guestPaid' => $guestPaid,
        'hostPayout' => $hostPayout,
        'discount' => $discount,
        'hostFee' => $hostServiceFee,
         ]);

}

public function search(Request $request)
{
    $authId = auth()->id(); // host id
    $search = $request->search;

    $customers = Customer::whereIn('id', function ($q) use ($authId) {
            $q->select('bookings.guest_id')
              ->from('bookings')
              ->join('properties', 'properties.id', '=', 'bookings.property_id')
              ->whereNotNull('bookings.guest_id')
              ->where('properties.user_id', $authId); // host owns property
        })
        ->where('full_name', 'LIKE', "%{$search}%")
        ->get();

    $result = $customers->map(function ($customer) use ($authId) {

        $booking = Booking::where('guest_id', $customer->id)
            ->whereHas('property', fn ($q) => $q->where('user_id', $authId))
            ->latest()
            ->first();

        $conversation = Conversation::whereHas('participants', function ($q) use ($authId) {
                $q->where('user_id', $authId)->where('role', 'host');
            })
            ->whereHas('participants', function ($q) use ($customer) {
                $q->where('user_id', $customer->id)->where('role', 'guest');
            })
            ->first();

        $lastMessage = "No messages yet";
        $lastTime = "";

        if ($conversation) {
            $message = Message::where('conversation_id', $conversation->id)
                ->latest('sent_at')
                ->first();

            if ($message) {
                $lastMessage = $message->body ?? 'Attachment';
                $lastTime = optional($message->sent_at)->format('h:i A');
            }
        }

        return [
            'id'          => $customer->id,
            'name'        => $customer->full_name,
            'avatar'      => $customer->profile_image
                ? asset('storage/customer/' . $customer->profile_image)
                : asset('storage/customer/avatar-1.jpg'),
            'last_message'=> $lastMessage,
            'last_time'   => $lastTime,
            'booking_id'  => $booking?->id,
            'property_id' => $booking?->property_id,
        ];
    });

    return response()->json($result->values());
}





public function abc()
{
    
}

public function xyz()
{
    
}

public function payout()
{
    
}
public function amountPayoutStatup()
{
    
}


public function newMessages(\App\Models\User $user, \Illuminate\Http\Request $request)
{
    $authId  = auth()->id();
    $afterId = $request->get('after_id');  // last message id we already have

    // however you find the conversation between these 2 users:
    $conversation = Conversation::whereHas('participants', function ($q) use ($authId) {
            $q->where('user_id', $authId);
        })
        ->whereHas('participants', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->first();

    if (!$conversation) {
        return response()->json([]);
    }

    $query = $conversation->messages()->orderBy('id');

    if ($afterId) {
        $query->where('id', '>', $afterId);
    }

    $messages = $query->get()->map(function ($m) use ($authId) {
        $attachment = $m->attachment ? asset('storage/' . $m->attachment) : null;

        return [
            'id'           => $m->id,
            'body'         => $m->body,
            'message_type' => $m->message_type,
            'attachment'   => $attachment,
            'original_name'=> $m->original_name,
            'sender_id'    => $m->sender_id,
            'sender_type'  => $m->sender_type,
            'is_me'        => $m->sender_id == $authId,
            'sent_at'      => $m->sent_at ? $m->sent_at->format('h:i A') : null,
        ];
    });

    return response()->json([
        'conversation_id' => $conversation->id,
        'messages' => $messages,
    ]);
}


//echo "<pre/>"; print_r($isAdmin); die;
/*
if (!$isAdmin) {
    $admin = User::find(1);  


    $conversation = Conversation::whereHas('participants', function ($q) use ($authId) {
            $q->where('user_id', $authId);
        })
        ->whereHas('participants', function ($q) use ($admin) {
            $q->where('user_id', $admin->id);
        })
        ->first();


    $messages = collect();
    $lastMessage = "No messages yet";
    $lastTime = null;

    if ($conversation) {
        $lastMessageRecord = Message::where('conversation_id', $conversation->id)
            ->orderBy('sent_at', 'DESC')
            ->first();

        if ($lastMessageRecord) {
            $lastMessage = $lastMessageRecord->body ?? "Attachment";
            $lastTime = $lastMessageRecord->sent_at;
        }

        $messages = Message::where('conversation_id', $conversation->id)
            ->orderBy('sent_at', 'ASC')
            ->get();
    }

    $contact = (object)[
        'user'         => $admin,
        'booking_id'   => null,
        'last_message' => $lastMessage,
        'last_time'    => $lastTime,
    ];

    $contacts = collect([$contact]);
    $chats    = collect([$contact]);
    $activeChat = $contact;

    return view('apps.messages', [
        'contacts'   => $contacts,
        'chats'      => $chats,
        'userCount'  => 1,
        'activeChat' => $activeChat,
        'messages'   => $messages,
        'activeUsers' => $activeUsers,
    ]);
}
*/


public function availableContacts()
{
    $authId = auth()->id();

    // Customers already in chat with me
    $alreadyChatCustomerIds = ConversationParticipant::where('user_id', $authId)
        ->pluck('conversation_id');

    $existingCustomerIds = ConversationParticipant::whereIn('conversation_id', $alreadyChatCustomerIds)
        ->where('user_id', '!=', $authId)
        ->pluck('user_id');

    // Fetch customers NOT already in chat
    return Customer::whereNotIn('id', $existingCustomerIds)
        ->select('id', 'full_name', 'profile_image')
        ->get();
}

public function addContact(Request $request)
{
    
    $userId = auth()->id();

    $contact = ChatContact::create([
        'user_id' => $userId,
        'contact_id' => $request->contact_id,
    ]);
      $user = User::find($request->contact_id);
      $profileImage = $user->profile_image ? asset('images/users/' . $user->profile_image): asset('images/users/default.jpg');

    return response()->json([
        'status' => true,
        'user' => [
            'id' => $user->id,
            'full_name' => $user->full_name,
             'profile_image' => $profileImage,
        ]
    ]);

}
}
