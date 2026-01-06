<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\Role;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request; 
use Carbon\Carbon;
use App\Notifications\EmailOtpNotification;
class RegisterController extends Controller
{
    use RegistersUsers;

    // Default; overridden below for buyers/sellers
    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    /* ---------------------------------------------------------
     * 1. Validation
     * ------------------------------------------------------- */
    protected function validator(array $data)
    {
        // Shared rules
        $rules = [
            'name'           => ['required', 'string', 'max:255'],
            //'phone_number'   => ['required'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
            //'privacy_policy' => ['required'],
            'email'          => ['required', 'string', 'email', 'max:255'],
        ];

        // Table-specific uniqueness rule
        $emailRule = $data['user_type'] === 'host'
            ? 'unique:users,email'
            : 'unique:customers,email';

        $rules['email'][] = $emailRule;

        return Validator::make($data, $rules);
    }

    /* ---------------------------------------------------------
     * 2. Create user / customer
     * ------------------------------------------------------- */
    protected function create(array $data)
    {
        //echo '<pre>';print_r($data);die;
        if ($data['user_type'] === 'host') {
            $user = User::create([
                'name'         => $data['name'],
                'email'        => $data['email'],
                'phone_number' => @$data['phone_number'],
                'password'     => Hash::make($data['password']),
                'type'         => 'host',
                'city'         => $data['city'],
                'country'         => $data['country'],
                'zip_code'         => $data['zip_code'],
                'office_address'   => $data['office_address'],

            ]);

            $this->attachRole($user, 'host', 'host');

            return $user;                               // <- must be model
        }

        // buyer or seller ➜ Customer model
        $customer = Customer::create([
            'full_name'     => $data['name'],
            'phone_number'  => @$data['phone_number'],
            'email' => $data['email'],
            'password'      => Hash::make($data['password']),
        ]);

        $this->attachRole($customer, $data['user_type'], 'customer');

        return $customer;                               // <- must be model
    }

    /* ---------------------------------------------------------
     * 3. Pick the right guard at runtime
     * ------------------------------------------------------- */
    protected function guard()
    {
        return in_array(request('user_type'), ['buyer', 'seller'])
            ? Auth::guard('customer')
            : Auth::guard(); // default "web"
    }

    /* ---------------------------------------------------------
     * 4. Redirect each type to its own dashboard
     * ------------------------------------------------------- */
    protected function redirectTo()
    {
        return in_array(request('user_type'), ['buyer', 'seller'])
            ? 'customer/dashboard'
            : '/home';
    }

    /* ---------------------------------------------------------
     * 5. Helper: attach role via spatie/laravel-permission
     * ------------------------------------------------------- */
    private function attachRole($model, string $roleName, string $guard)
    {
        $role = Role::where([
            ['name', ucfirst($roleName)],
            ['guard_name', $guard],
        ])->first();

        if ($role) {
            DB::table('model_has_roles')->insert([
                'role_id'    => $role->id,
                'model_type' => get_class($model),
                'model_id'   => $model->id,
            ]);
			
			 if ($model instanceof Customer) {
				$model->role_id = $role->id;
				$model->save();
			}
        }
		
    }
protected function registered(Request $request, $user)
{

    $otp = rand(100000, 999999);

    $user->email_otp = $otp;
    $user->email_otp_expires_at = Carbon::now()->addMinutes(10);
    $user->email_verified_at = null;
    $user->save();

    $user->notify(new EmailOtpNotification($otp));
}


public function register(Request $request)
{
    $this->validator($request->all())->validate();

    $user = $this->create($request->all());


    $this->registered($request, $user);
      session([
        'otp_user_id' => $user->id,
        'otp_user_guard' => $request->user_type === 'host' ? 'web' : 'customer',
    ]);

    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Registration successful. OTP sent to your email.',
            'redirect_url' => route('verify.email.form'),
        ], 201);
    }

    return redirect()->route('verify.email.form');
}

public function showVerifyForm()
{
    return view('auth.verify-email-otp');
}

public function verifyEmail(Request $request)
{
    $request->validate([
        'otp' => 'required|digits:6',
    ]);

    $userId = session('otp_user_id');
    $guard  = session('otp_user_guard');

    if (! $userId || ! $guard) {
        return redirect()->route('register')
            ->withErrors(['otp' => 'Session expired. Please register again.']);
    }

    $user = $guard === 'customer'
        ? Customer::find($userId)
        : User::find($userId);

    if (! $user) {
        return back()->withErrors(['otp' => 'User not found.']);
    }

    if (
        $user->email_otp !== $request->otp ||
        now()->gt($user->email_otp_expires_at)
    ) {
        return back()->withErrors(['otp' => 'Invalid or expired OTP']);
    }


    $user->email_verified_at = now();
    $user->email_otp = null;
    $user->email_otp_expires_at = null;
    $user->save();


    Auth::guard($guard)->login($user);
    $request->session()->regenerate();
    session()->forget(['otp_user_id', 'otp_user_guard']);

   return redirect('/customer/dashboard')
        ->with('success', 'Email verified successfully.');
}





}
