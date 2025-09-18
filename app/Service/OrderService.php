<?php

namespace App\Service;

use App\Models\Cart;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    /**
     *  Store a new order in the database.
     *  تخزين طلب جديد في قاعدة البيانات
     */
    static function storOrder(
        string $transaction_id,
        int $buyer_id,
        string $status,
        float $total_amount,
        float $paid_amount,
        string $payment_method,
        string $currency
    ) {
        try {
            $order = new Order();
            $order->invoice_id = Str::uuid()->toString(); //uniqid();
            $order->buyer_id = $buyer_id;
            $order->status = $status;
            $order->total_amount = $total_amount;
            $order->paid_amount = $paid_amount;
            $order->currency = $currency;
            $order->payment_method = $payment_method;
            $order->transaction_id = $transaction_id;
            $order->save();

            /** Store Order Item */
            $cart = Cart::with('course')->where('user_id', $buyer_id);
            $cart_items = $cart->get();
            foreach ($cart_items as $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->course_id = $item->course_id;
                $orderItem->commission_rate = config('settings.commission_rate');
                $orderItem->price = $item->course->discount > 0
                    ? $item->course->calacPriceDiscount()
                    : $item->course->price;
                $orderItem->save();

                /** Store Enrollment */
                $enrollment = new Enrollment();
                $enrollment->user_id = $buyer_id;
                $enrollment->course_id = $item->course_id;
                $enrollment->instructor_id = $item->course->instructor_id;
                $enrollment->save();
                $instructor_wallet = $item->course->instructor;
                $instructor_wallet->wallet += calculateCommission($orderItem->price, config('settings.commission_rate'));
                // $instructor_wallet->wallet += calculateCommission(
                //     $item->course->discount > 0 ?
                //         $item->course->discount :
                //         $item->course->price,
                //     config('settings.commission_rate')
                // );
                $instructor_wallet->save(); // تحديث رصيد المحفظة للمدرب | Update instructor wallet balance 
            }
            /** Add commission to instructor wallet */


            /** clear cart */
            $cart->delete(); // حذف السلة بعد اتمام عملية الدفع | Clear the cart after payment is completed
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    /** Improved Code  */
    function storeOrder2()
    {
        DB::transaction(function ($transaction_id, $buyer_id, $status, $total_amount, $paid_amount, $payment_method, $currency) {
            $order = new Order();
            $order->invoice_id = Str::uuid()->toString();
            $order->buyer_id = $buyer_id;
            $order->status = $status;
            $order->total_amount = $total_amount;
            $order->paid_amount = $paid_amount;
            $order->currency = $currency;
            $order->payment_method = $payment_method;
            $order->transaction_id = $transaction_id;
            $order->save();

            $cart_items = Cart::with('course.instructor')->where('user_id', $buyer_id)->get();

            $orderItemsData = [];
            $enrollmentsData = [];
            $walletsUpdate = [];

            foreach ($cart_items as $item) {
                $price = $item->course->discount > 0
                    ? $item->course->calacPriceDiscount()
                    : $item->course->price;

                $commission = calculateCommission($price, config('settings.commission_rate'));

                $orderItemsData[] = [
                    'order_id' => $order->id,
                    'course_id' => $item->course_id,
                    'commission_rate' => config('settings.commission_rate'),
                    'price' => $price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $enrollmentsData[] = [
                    'user_id' => $buyer_id,
                    'course_id' => $item->course_id,
                    'instructor_id' => $item->course->instructor_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // جمع عمولات كل مدرب
                if (!isset($walletsUpdate[$item->course->instructor_id])) {
                    $walletsUpdate[$item->course->instructor_id] = 0;
                }
                $walletsUpdate[$item->course->instructor_id] += $commission;
            }

            OrderItem::insert($orderItemsData);
            Enrollment::insert($enrollmentsData);

            foreach ($walletsUpdate as $instructor_id => $amount) {
                User::where('id', $instructor_id)
                    ->increment('wallet', $amount);
            }

            // حذف السلة
            Cart::where('user_id', $buyer_id)->delete();
        });
    }
}
