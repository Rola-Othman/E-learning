<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Withdraw;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{
    /**
     * عرض صفحة السحب للمدرب
     * Display Withdraw page for instructor
     * @return View
     */
    function index(): View
    {
        return view('frontend.instructor-dashboard.withdraw.index');
    }

    /**
     *  عرض صفحة طلب سحب المبلغ
     * Display request payout page
     * @return View
     */
    function requestPayoutIndex(): View
    {
        $currentBalance = user()->wallet;
        $pendingBalance = Withdraw::where('instructor_id', user()->id)->where('status', 'pending')->sum('amount');
        $totalPayout = Withdraw::where('instructor_id', user()->id)->where('status', 'approved')->sum('amount');
        return view('frontend.instructor-dashboard.withdraw.request-payout', compact('currentBalance', 'pendingBalance', 'totalPayout'));
    }

    /**
     * ارسال طلب سحب المبلغ للادمين
     * Send Request Withdraw to admin 
     * @param Request $request
     * @return RedirectResponse
     */
    function requestPayout(Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'numeric']
        ]);

        $currentBalance = user()->wallet;
        if ($currentBalance < $request->amount) {
            notyf()->error('Insufficient Balance!');
            return redirect()->back();
        }

        $isThareWithdrawPending = Withdraw::where('instructor_id', user()->id)->where('status', 'pending')->exists();
        if ($isThareWithdrawPending) {
            notyf()->error('Withdraw Request Already Pending!');
            return redirect()->back();
        }

        $withdraw = new Withdraw();
        $withdraw->instructor_id = user()->id;
        $withdraw->amount = $request->amount;
        $withdraw->save();
        notyf()->success('Withdraw Request Sent');
        return redirect()->back();
    }
}
