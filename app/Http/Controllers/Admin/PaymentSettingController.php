<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Faker\Provider\ar_EG\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PaymentSettingController extends Controller
{
    /**
     *  عرض صفحة إعدادات الدفع | Display the payment settings page
     * @return View
     */
    function index(): View
    {
        return view('admin.payment-setting.index');
    }

    /**
     * حفظ إعدادات باي بال | Save PayPal settings
     * @param Request $request
     *  @return RedirectResponse
     */
    function paypalSetting(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'paypal_mode' => ['required', 'in:live,sandbox'],
            'paypal_currency' => ['required'],
            'paypal_rate' => ['required', 'numeric'],
            'paypal_client_id' => ['required'],
            'paypal_client_secret' => ['required'],
            'paypal_app_id' => ['required'],
        ]);

        foreach ($validatedData as $key => $value) {
            PaymentSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget('gatewaySettings'); // Clear the cache for payment settings
        notyf()->success('Updated successfully');
        return redirect()->back();
    }

      function stripeSetting(Request $request): RedirectResponse
    {
        //dd($request->all());

        $validatedData = $request->validate([
            'stripe_status' => ['required', 'in:active,inactive'],
            'stripe_currency' => ['required'],
            'stripe_currency_rate' => ['required', 'numeric'],
            'stripe_publishable_key' => ['required'],
            'stripe_secret' => ['required'],
        ]);
        //dd($validatedData);
        foreach ($validatedData as $key => $value) {
            PaymentSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget('gatewaySettings'); // Clear the cache for payment settings
        notyf()->success('Updated successfully');
        return redirect()->back();
    }
}
