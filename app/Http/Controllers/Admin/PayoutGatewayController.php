<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayoutGateway;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Http\Response;

class PayoutGatewayController extends Controller
{
    /**
     * Display a listing of the resource.
     * عرض بوابات الدفع
     * @return View
     */
    public function index(): View
    {
        $gateways = PayoutGateway::paginate(25);
        return view('admin.payout-gateway.index', compact('gateways'));
    }

    /**
     * Show the form for creating a new resource.
     * عرض فورم الاضافة 
     * @return View
     */
    public function create(): View
    {
        return view('admin.payout-gateway.create');
    }

    /**
     * Store a newly created resource in storage.
     * حفظ بوابة دفع جديدة 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'boolean'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $gateway = new PayoutGateway();
        $gateway->name = $request->name;
        $gateway->status = $request->status;
        $gateway->description = $request->description;
        $gateway->save();
        notyf()->success('Created Successfully');
        return redirect()->route('admin.payout-gateway.index');
    }


    /**
     * Show the form for editing the specified resource.
     * عرض فورم التعديل 
     * @param PayoutGateway $payout_gateway
     * @return View
     */
    public function edit(PayoutGateway $payout_gateway)
    {
        return view('admin.payout-gateway.edit', compact('payout_gateway'));
    }

    /**
     * Update the specified resource in storage.
     * حفظ التعديلات
     * @param Request $request
     * @param PayoutGateway $payout_gateway
     * @return RedirectResponse
     */
    public function update(Request $request, PayoutGateway $payout_gateway): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'boolean'],
             'description' => ['required', 'string', 'max:1000']
        ]);

        $payout_gateway->name = $request->name;
        $payout_gateway->status = $request->status;
        $payout_gateway->description = $request->description;
        $payout_gateway->save();
        notyf()->success('Updated Successfully');
        return redirect()->route('admin.payout-gateway.index');
    }

    /**
     * Remove the specified resource from storage.
     * حذف بوابة دفع
     * @param PayoutGateway $payout_gateway
     * @return Response
     */
    public function destroy(PayoutGateway $payout_gateway):Response
    {
        try {
            $payout_gateway->delete();
            notyf()->success('Deleted Successfully');
            return response(['message' => 'Deleted Successfully'], 200);
        } catch (Exception $e) {
            logger("Course Levels Error >> " . $e);
            return response(['message' => 'Something went wrong'], 500);
        }
    }
}
