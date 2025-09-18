<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * عرض صفحة الطلبات | Display the orders page.
     * @return View
     */
    function index() : View {
        $orders = Order::with('customer')->paginate(25);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * عرض تفاصيل الطلب | Display order details.
     * @param Order $order
     * @return View
     */
    function show(Order $order) : View {
        return view('admin.orders.show', compact('order'));
        
    }
}
