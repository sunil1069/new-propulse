<?php
// app/Http/Controllers/Account/PersonalInfoController.php
namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use App\Models\UserEmergencyContact;
use App\Models\UserIdentityDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonalInfoController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
           // dd($user->profile);
        return view('apps.personal-information', [
            'profile'   => $user->profile ?? new UserProfile(),
            'identity'  => $user->identityDocument ?? new UserIdentityDocument(),
            'emergency' => $user->emergencyContact ?? new UserEmergencyContact(),
        ]);
    }

    public function updateProfile(Request $request)
    {
    
        $user = $request->user();

        $data = $request->validate([
            'legal_name'          => 'nullable|string|max:255',
            'preferred_first_name'=> 'nullable|string|max:255',
            'email'               => 'nullable|email',
            'phone_country_code'  => 'nullable|string|max:10',
            'phone_number'        => 'nullable|string|max:30',
            'country'             => 'nullable|string|max:100',
            'district'            => 'nullable|string|max:100',
            'city'                => 'nullable|string|max:100',
            'zipcode'             => 'nullable|string|max:20',
            'address_line'        => 'nullable|string|max:255',
            'avatar'              => 'nullable|image|max:1024',
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar_path'] = $path;
        }

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('status', 'Profile updated');
    }

    public function updateIdentity(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'type'           => 'required|string|max:50',
            'document_number'=> 'nullable|string|max:100',
            'expiry_date'    => 'nullable|date',
            'photo'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('identity', 'public');
            $data['photo_path'] = $path;
        }

        $data['status'] = 'pending';

        $user->identityDocument()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('status', 'Identity submitted');
    }

    public function updateEmergency(Request $request)
    {
          $user = $request->user();

        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'relationship'      => 'nullable|string|max:255',
            'email'             => 'nullable|email',
            'phone_country_code'=> 'nullable|string|max:10',
            'phone_number'      => 'nullable|string|max:30',
            'preferred_language'=> 'nullable|string|max:50',
        ]);

        $user->emergencyContact()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('status', 'Emergency contact updated');
    }
}
