<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Course;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    function index(): View
    {
        $todaysOrder = Order::whereDate('created_at', Carbon::today())->sum('total_amount');
        $thisWeekOrders = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_amount');
        $thisMonthOrders = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)->sum('total_amount');
        $thisYearOrders = Order::whereYear('created_at', Carbon::now()->year)->sum('total_amount');
        $totalOrders = Order::count();
        $pendingCourses = Course::where('is_approved', 'pending')->count();
        $rejectedCourses  = Course::where('is_approved', 'rejected')->count();
        $totalCourses = Course::where('is_approved', 'approved')->count();



        //** طريقة المتدرب */
        // $monthlyOrderSums = [];
        //         $monthlyOrderCounts = [];

        //         for($month = 1; $month <= 12; $month++) {
        //             $monthlyOrderSums[] = Order::whereMonth('created_at', $month)
        //             ->whereYear('created_at', Carbon::now()->year)
        //             ->sum('total_amount'); // استرجاع مجموع الطلبات خلال الشهر الحالي

        //             $monthlyOrderCounts[] = Order::whereMonth('created_at', $month)
        //             ->whereYear('created_at', Carbon::now()->year)
        //             ->count(); // استرجاع عدد الطلبات للشهر الحالي
        //         }

        //** طريقة متقدمة */

        $orders = Order::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total_sum, COUNT(*) as total_count')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->get()
            ->keyBy('month');

        // تهيئة 12 شهر بقيم صفرية
        $monthlyOrderSums = [];
        $monthlyOrderCounts = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyOrderSums[] = isset($orders[$month]) ? $orders[$month]->total_sum : 0;
            $monthlyOrderCounts[] = isset($orders[$month]) ? $orders[$month]->total_count : 0;
        }


        $recentCourses = Course::orderBy('created_at', 'desc')->take(5)->get();
        $recentBlogs = Blog::orderBy('created_at', 'desc')->take(5)->get();
        $recentOrders = Order::orderBy('created_at', 'desc')->take(5)->get();


        return view('admin.dashboard', compact(
            'todaysOrder',
            'thisWeekOrders',
            'thisMonthOrders',
            'thisYearOrders',
            'totalOrders',
            'pendingCourses',
            'rejectedCourses',
            'totalCourses',
            'monthlyOrderSums',
            'monthlyOrderCounts',
            'recentCourses',
            'recentBlogs',
            'recentOrders'
        ));
    } // عرض الداش بورد الخاصة للادمين
}
