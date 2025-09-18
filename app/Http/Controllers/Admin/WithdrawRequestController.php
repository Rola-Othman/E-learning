<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdraw;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WithdrawRequestController extends Controller
{
    /**
     *  عرض صفحة الموافقة ع طلبات السحب للمدربين
     * Display Approval on withdraw request for instructors 
     * @return View
     */
    function index(): View
    {
        $withdraws = Withdraw::with('instructor')->paginate(25);
        return view('admin.withdraw-request.index', compact('withdraws'));
    }
    /**
     * عرض تفاصيل السحب بطلب المدرب
     * Display Details of the withdraw request 
     * @return View
     * @param Withdraw $withdraw
     */
    function show(Withdraw $withdraw): View
    {
        return view('admin.withdraw-request.show', compact('withdraw'));
    }

    /**
     * تحديث حالة طلب السحب للمدرب
     * Update status of the withdraw request for instructor
     * @return RedirectResponse
     * @param Request $request
     * @param Withdraw $withdraw
     */
    function updateStatus(Request $request, Withdraw $withdraw): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,rejected,approved']
        ]);
        
        $withdraw->status = $request->status;
        if ($request->status != 'approved') {
            $withdraw->instructor->wallet = ($withdraw->instructor->wallet - $withdraw->amount);
            $withdraw->instructor->save();
        }
        $withdraw->save();
        notyf()->success('Updated Succfully');
        return redirect()->route('admin.withdraw-request.index');
    }
}
