<?php

namespace App\Http\Controllers\FrontEnd;

use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Checkout\Session as StripeSession;
use App\Http\Controllers\Controller;
use App\Service\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;

class PaymentController extends Controller
{
    /**
     * عرض صفحة نجاح عملية الدفع | Display the payment success page
     * @return View
     */
    function orderSuccess(): View
    {
        return view('frontend.pages.order-success');
    }
    /**
     * عرض صفحة فشل عملية الدفع | Display the payment Failed page
     * @return View
     */
    function orderFailed(): View
    {
        return view('frontend.pages.order-failed');
    }

    /**
     * اعدادات باي بال | PayPal configuration settings
     * @return array
     */
    function paypalConfig(): array
    {
        return [
            'mode'    => config('gateway_settings.paypal_mode'),
            'sandbox' => [
                'client_id'         => config('gateway_settings.paypal_client_id'),
                'client_secret'     => config('gateway_settings.paypal_client_secret'),
                'app_id'            => 'APP-80W284485P519543T',
            ],
            'live' => [
                'client_id'         => config('gateway_settings.paypal_client_id'),
                'client_secret'     => config('gateway_settings.paypal_client_secret'),
                'app_id'            => config('gateway_settings.paypal_app_id'),
            ],

            'payment_action' => 'Sale',
            'currency'       => config('gateway_settings.paypal_currency'),
            'notify_url'     => '',
            'locale'         => 'en_US',
            'validate_ssl'   => false,
        ];
    }

    /**
     * اعادة التوجيه الى باي بال لبدء عملية الدفع
     * Redirect to PayPal to start the payment process.
     */
    function payWithPaypal()
    {
        // dd($this->paypalConfig());
        $provider = new PayPalClient($this->paypalConfig()); // Create a new instance of the PayPal client | انشاء اوبجكت جديد من  باي بال
        $provider->getAccessToken(); // Get the access token from PayPal | الحصول على توكن من باي بال لتنفيذ العمليات
        $paypalAmount = cartTotal() * config('gateway_settings.paypal_rate'); // استرجاع مبلغ السلة | Retrieve the cart total amount

        $response = $provider->createOrder([
            'intent' => 'CAPTURE', // تعني أن الدفع سيتم مباشرةً (ليس محفوظ فقط، بل سيُسحب فورًا عند الموافقة).
            'application_context' => [
                'return_url' => route('paypal.success'),
                'cancel_url' => route('paypal.cancel'),
            ], // تحديد الروابط التي سيتم إعادة التوجيه إليها بعد نجاح أو إلغاء الدفع | Specify the links to redirect after payment success or cancellation
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => config('paypal.currency'),
                        'value' => $paypalAmount,
                    ],
                ], //  تحديد تفاصيل المبلغ الذي سيتم دفعه | Specify the payment amount details
            ],
        ]); //إنشاء طلب شراء جديد على PayPal | create a new purchase order on PayPal

        if (isset($response['id']) && $response['id']) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] == 'approve') {
                    return redirect()->away($link['href']); // إعادة التوجيه إلى رابط الموافقة على الدفع | Redirect to the payment approval link
                }
            }
        }
    }

    function paypalSuccess(Request $request)
    {
        $provider = new PayPalClient($this->paypalConfig()); // Create a new instance of the PayPal client | انشاء اوبجكت جديد من  باي بال
        $provider->getAccessToken(); // Get the access token from PayPal | الحصول على توكن من باي بال لتنفيذ العمليات
        $response = $provider->capturePaymentOrder($request->token); // هل العملية نجحت ام لا 
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            $capture = $response['purchase_units'][0]['payments']['captures'][0];
            $transactionId = $capture['id'];
            $paidAmount = $capture['amount']['value'];
            $currency = $capture['amount']['currency_code'];

            try {
                OrderService::storOrder(
                    $transactionId,
                    Auth::id(),
                    'approved',
                    $paidAmount,
                    $paidAmount,
                    'paypal',
                    $currency
                );
                return redirect()->route('order.success'); // إعادة التوجيه إلى صفحة النجاح | Redirect to the success page
            } catch (\Throwable $th) {
                throw $th;
            }
        }
        return redirect()->route('order.failed'); // إعادة التوجيه إلى صفحة الفشل | Redirect to the failed page
    }

    /**
     * اعادة التوجيه الى صفحة السترايب لاتمام عملية الدفع | Redirect to Stripe to complete the payment process
     */
    function payWithStripe()
    {
        Stripe::setApiKey(config('gateway_settings.stripe_secret'));

        /** !!! WARNNING: you have to remove it on live !!! */
        \Stripe\ApiRequestor::setHttpClient(new \Stripe\HttpClient\CurlClient([
            CURLOPT_SSL_VERIFYPEER => false,
        ]));
        /** !!! */

        $payableAmount = (cartTotal() * 100) * config('gateway_settings.stripe_currency_rate');; // تحويل المبلغ الى سنتات او هللات | Convert the amount to cents
        $quantityCount = cartCount();

        $response = StripeSession::create([
            'line_items' => [
                [
                    [
                        'price_data' => [
                            'currency' => config('gateway_settings.stripe_currency'),
                            'product_data' => [
                                'name' => 'Course'
                            ],
                            'unit_amount' => $payableAmount
                        ],
                        'quantity' => $quantityCount
                    ]
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel')
        ]);
        return redirect()->away($response->url); // إعادة التوجيه إلى رابط الدفع في سترايب | Redirect to the Stripe payment link
    }

    /**
     * نجاح عملية الدفع عن طريق سترايب | Stripe payment success
     * @param Request $request
     * @return RedirectResponse
     */
    function stripeSuccess(Request $request)
    {
        Stripe::setApiKey(config('gateway_settings.stripe_secret'));
        /** !!! WARNNING: you have to remove it on live !!! */
        \Stripe\ApiRequestor::setHttpClient(new \Stripe\HttpClient\CurlClient([
            CURLOPT_SSL_VERIFYPEER => false,
        ]));
        /** !!! */
        $response = StripeSession::retrieve($request->session_id); // استرجاع معلومات الجلسة من سترايب | Retrieve session information from Stripe
        if ($response->payment_status === 'paid') {
            $transactionId = $response->payment_intent;
            $paidAmount = $response->amount_total / 100; // تحويل السنتات او الهللات الى مبلغ كامل 
            $currency = $response->currency;

            try {
                OrderService::storOrder(
                    $transactionId,
                    Auth::id(),
                    'approved',
                    $paidAmount,
                    $paidAmount,
                    'stripe',
                    $currency
                );
                return redirect()->route('order.success'); // إعادة التوجيه إلى صفحة النجاح | Redirect to the success page
            } catch (\Throwable $th) {
                throw $th;
            }
        }
        return redirect()->route('order.failed'); // إعادة التوجيه إلى صفحة الفشل | Redirect to the failed page
    }

    /**
     * فشل او الغاء عملية الدفع عن طريق سترايب | Stripe payment cancel or failure
     * @param Request $request
     * @return RedirectResponse
     */
    function stripeCancel(Request $request)
    {
        return redirect()->route('order.failed'); // إعادة التوجيه إلى صفحة الفشل | Redirect to the failed page

    }
}
