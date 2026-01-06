<?php
// app/Http/Controllers/Account/LocalizationController.php
namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LocalizationController extends Controller
{
    public function edit(Request $request)
    {
        $settings = $request->user()->settings ?? new UserSetting();

        return view('apps.language-currency', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'preferred_language' => 'required|string|max:10',
            'preferred_currency' => 'required|string|max:10',
            'time_zone'          => 'required|string|max:100',
        ]);

        $user = $request->user();
        $user->settings()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('status', 'Language & currency updated');
    }
}

