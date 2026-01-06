<?php

// app/Http/Controllers/Account/PaymentSettingsController.php
namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\PayoutMethod;
use App\Models\PaymentMethod;
use App\Models\UserPaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentSettingsController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('apps.payments', [
            'payoutMethods' => $user->payoutMethods,
            'settings'      => $user->paymentSettings ?? new UserPaymentSetting(),
        ]);
    }

    public function storePayoutMethod(Request $request)
    {
        $data = $request->validate([
            'provider'           => 'required|string|max:50',
            'display_name'       => 'required|string|max:255',
            'external_account_id'=> 'nullable|string|max:255',
        ]);

        $user = $request->user();

        $payout = $user->payoutMethods()->create($data);

        // set as default if first one
        if (! $user->paymentSettings?->default_payout_method_id) {
            $payout->is_default = true;
            $payout->save();

            $user->paymentSettings()->updateOrCreate(
                ['user_id' => $user->id],
                ['default_payout_method_id' => $payout->id]
            );
        }

        return back()->with('status', 'Payout method added');
    }

       /**
     * Save payout-related settings.
     * For now this is a stub; you can extend to store default payout method etc.
     */
    public function updatePayout(Request $request)
    {
      
        $user    = $request->user();
        $setting = $user->paymentSettings()->firstOrCreate(['user_id' => $user->id]);

        if ($request->filled('default_payout_method_id')) {
            $payoutId = (int) $request->input('default_payout_method_id');
            $ownsPayout = $user->payoutMethods()->where('id', $payoutId)->exists();

            if (! $ownsPayout) {
                return back()->withErrors(['payout' => 'You can only select your own payout methods.']);
            }

            DB::transaction(function () use ($user, $payoutId, $setting) {
                $user->payoutMethods()->update(['is_default' => false]);
                $user->payoutMethods()->where('id', $payoutId)->update(['is_default' => true]);
                $setting->default_payout_method_id = $payoutId;
                $setting->save();
            });
        } else {
            $setting->save();
        }

        // If you have additional fields, validate + assign here
        // Example: payout_notes field or default_payout_method_id.

        $setting->save();

        return back()->with('status', 'Payout preferences saved.');
    }

    /**
     * "Set up payouts" – usually go to Stripe Connect onboarding or similar.
     */
    public function setupPayout(Request $request)
    {
        // Stub – generate onboarding link here.
        // return redirect($stripeOnboardingUrl);

        return redirect()->route('account.payments.edit')
                         ->with('status', 'Payout setup flow not implemented yet.');
    }



    public function updateServiceFee(Request $request)
    {
        $data = $request->validate([
            'service_fee_mode' => 'required|in:single,split',
        ]);

        $user = $request->user();
        $user->paymentSettings()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('status', 'Service fee setting updated');
    }

    public function storeGiftCoupon(Request $request)
    {
       
        $user   = $request->user();
        $action = $request->input('action');

        if ($action === 'gift_card') {
            $data = $request->validate([
                'gift_card_pin' => 'required|string',
            ]);

            $user->paymentSettings()->updateOrCreate(
                ['user_id' => $user->id],
                ['last_gift_card_code' => $data['gift_card_pin']]
            );

            return back()->with('status', 'Gift card saved. We will apply it to eligible bookings.');
        }

        if ($action === 'coupon') {
            $data = $request->validate([
                'coupon_code' => 'required|string',
            ]);

            $user->paymentSettings()->updateOrCreate(
                ['user_id' => $user->id],
                ['last_coupon_code' => $data['coupon_code']]
            );

            return back()->with('status', 'Coupon saved to your account.');
        }

        // Generic save button – nothing special to persist yet
        return back()->with('status', 'Payment settings saved.');
    }


/**
     * Manage saved payment methods for the logged in user.
     */

    public function manage(Request $request)
    {
        $user = $request->user();

        $methods = $user->paymentMethods()
            ->orderByDesc('is_default')
            ->orderBy('created_at')
            ->get();

        return view('apps.payments-manage', [
            'methods' => $methods,
        ]);
    }


    /**
     * Set a payment method as default for the user.
     */
    public function setDefault(Request $request, PaymentMethod $paymentMethod)
    {
        $user = $request->user();

        // ensure it belongs to this user
        abort_if($paymentMethod->user_id !== $user->id, 403);

        DB::transaction(function () use ($user, $paymentMethod) {
            $user->paymentMethods()->update(['is_default' => false]);
            $paymentMethod->is_default = true;
            $paymentMethod->save();
        });

        return back()->with('status', 'Default payment method updated.');
    }

    /**
     * Remove a payment method.
     * (You can also call Stripe / gateway here to detach it.)
     */
    public function destroy(Request $request, PaymentMethod $paymentMethod)
    {
        $user = $request->user();

        abort_if($paymentMethod->user_id !== $user->id, 403);

        if ($paymentMethod->is_default &&
            $user->paymentMethods()->count() === 1) {
            return back()->withErrors([
                'payment_method' => 'You cannot delete your only payment method.',
            ]);
        }

        // TODO: detach from Stripe / gateway if needed

        $paymentMethod->delete();

        return back()->with('status', 'Payment method removed.');
    }

}
