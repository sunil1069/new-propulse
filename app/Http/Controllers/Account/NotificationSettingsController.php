<?php

// app/Http/Controllers/Account/NotificationSettingsController.php
namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\NotificationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NotificationSettingsController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $categories = NotificationCategory::all()->keyBy('id');

        $preferences = $user->notificationPreferences()
            ->get()
            ->keyBy('notification_category_id');

        return view('apps.notifications', compact('categories','preferences'));
    }

    public function update(Request $request)
    {

        $user = $request->user();

        $categories = NotificationCategory::pluck('id');

        foreach ($categories as $categoryId) {
            $user->notificationPreferences()->updateOrCreate(
                ['notification_category_id' => $categoryId],
                [
                    'email'      => $request->boolean("category.$categoryId.email"),
                    'sms'        => $request->boolean("category.$categoryId.sms"),
                    'phone_call' => $request->boolean("category.$categoryId.phone_call"),
                ]
            );
        }

        return back()->with('status', 'Notification settings saved.');
    }
}

