<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopBar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TopBarController extends Controller
{
    /**
     * عرض فورم اضافة شريط القائمة العلوية
     * Display add from for top bar
     * @return View
     */
    public function index():View
    {
        $topBar = TopBar::first();
        return view('admin.top-bar.index', compact('topBar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * حفظ بيانات التوب بار | Save info of topbar
     * @param Request $request
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'max:255'],
            'offer_name' => ['nullable', 'string', 'max:255'],
            'offer_short_description' => ['nullable', 'string', 'max:255'],
            'offer_button_text' => ['nullable', 'string', 'max:255'],
            'offer_button_url' => ['nullable', 'string', 'max:255'],
        ]);

        TopBar::updateOrCreate(['id'=>1], $validatedData);
        return redirect()->back()->with('success', 'Updated Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
