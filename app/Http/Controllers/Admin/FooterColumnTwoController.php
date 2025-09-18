<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterColumnTwo;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FooterColumnTwoController extends Controller
{
     public function index(): View
    {
        $columnTwo = FooterColumnTwo::where('status', 1)->paginate(20);
        return view('admin.footer.column-two.index', compact('columnTwo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View
    {
        return view('admin.footer.column-two.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request):RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        $footerColTwo = new FooterColumnTwo();
        $footerColTwo->title = $request->title;
        $footerColTwo->url = $request->url;
        $footerColTwo->status = $request->status;
        $footerColTwo->save();

        return redirect()->route('admin.footer-column-two.index')->with('success', 'Created Successfully');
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
    public function edit(FooterColumnTwo $footer_column_two):View
    {
        return view('admin.footer.column-two.edit', compact('footer_column_two'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FooterColumnTwo $footer_column_two):RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        $footerColTwo = $footer_column_two;
        $footerColTwo->title = $request->title;
        $footerColTwo->url = $request->url;
        $footerColTwo->status = $request->status;
        $footerColTwo->save();

        return redirect()->route('admin.footer-column-two.index')->with('success', 'Updated Successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FooterColumnTwo $footer_column_two):Response
    {
        try {
            $footer_column_two->delete();
            notyf()->success('Deleted Successfully');
            return response(['message' => 'Deleted Successfully'], 200);
        } catch (Exception $e) {
            logger("Footer Column Two Error >> " . $e);
            return response(['message' => 'Something went wrong'], 500);
        }
    }
}
