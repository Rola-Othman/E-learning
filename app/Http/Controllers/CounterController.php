<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use Illuminate\Contracts\View\View;
use Illuminate\Http;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CounterController extends Controller
{
    /**
     * عرض صفحة اضافة قسم الكونتر في الابوت يز | Show the counter section page in about page
     * @return View
     */
    public function index(): View
    {
        $counter = Counter::first();
        return view('admin.sections.counter.index', compact('counter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * حفظ او انشاء قسم الكونتر في الابوت يز | Store or create the counter section in about page
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'counter_one' => ['required', 'numeric'],
            'title_one' => ['required', 'string', 'max:255'],
            'counter_two' => ['required', 'numeric'],
            'title_two' => ['required', 'string', 'max:255'],
            'counter_three' => ['required', 'numeric'],
            'title_three' => ['required', 'string', 'max:255'],
            'counter_four' => ['required', 'numeric'],
            'title_four' => ['required', 'string', 'max:255'],
        ]);

        Counter::updateOrCreate(
            ['id' => 1],
            $validatedData
        );

        return redirect()->back()->with('success', 'Updated successfully');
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
