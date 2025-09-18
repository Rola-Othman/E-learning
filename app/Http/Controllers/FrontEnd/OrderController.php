<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    /**
     * عرض صفحة الطلبات
     * Display the order page.
     * @return View
     */
    function index() :View {
        $orderItems = OrderItem::whereHas('course', function($query){
            $query->where('instructor_id', user()->id);
        })->paginate(25); // راح تجيب السجلات المرتبطة مع الفلترة
        return view('frontend.instructor-dashboard.order.index', compact('orderItems'));
    }
}
