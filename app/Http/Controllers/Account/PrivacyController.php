<?php
// app/Http/Controllers/Account/PrivacyController.php
namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\UserPrivacySetting;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserDataRequest;
use App\Notifications\UserDataRequested;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
//use App\Mail\BookingInvoiceMail;

class PrivacyController extends Controller
{
    public function edit(Request $request)
    {
       $user = $request->user();

        $setting = $user->privacySetting ?: new UserPrivacySetting([
            'read_receipts'              => true,
            'include_listings_in_search' => true,
            'show_home_city_country'     => false,
            'show_trip_type'             => false,
            'show_length_of_stay'        => false,
            'show_booked_services'       => false,
        ]);

       
        return view('apps.privacy', ['setting' => $setting]);
    }

    public function update(Request $request)
    {
       // dd($request->all());
        $data = $request->validate([
            'show_profile_to_public'     => 'boolean',
            'show_last_seen'             => 'boolean',
            'share_activity_with_hosts'  => 'boolean',
            'share_activity_with_guests' => 'boolean',
        ]);

        $user = $request->user();
        $user->privacySettings()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('status', 'Privacy updated');
    }

   public function requestData(Request $request)
{
    $requestData = UserDataRequest::create([
        'user_id' => auth()->id(),
        'type'    => $request->action,
        'status'  => 'pending',
    ]);


    $admins = User::where('role', 'admin')->get();
    Notification::send($admins, new UserDataRequested($requestData));

    return back()->with('success', 'Your data request has been sent to admin.');
}

public function deleteAccount(Request $request)
{
    $requestData = UserDataRequest::create([
        'user_id' => auth()->id(),
        'type'    => 'delete-account',
        'status'  => 'pending',
    ]);

    $admins = User::where('role', 'admin')->get();
    Notification::send($admins, new UserDataRequested($requestData));

    return back()->with('success', 'Account deletion request sent to admin.');
}
}

