<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterColumnOne;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class FooterColumnOneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $columnOne = FooterColumnOne::where('status', 1)->paginate(20);
        return view('admin.footer.column-one.index', compact('columnOne'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View
    {
        return view('admin.footer.column-one.create');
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

        $footerColOne = new FooterColumnOne();
        $footerColOne->title = $request->title;
        $footerColOne->url = $request->url;
        $footerColOne->status = $request->status;
        $footerColOne->save();

        return redirect()->route('admin.footer-column-one.index')->with('success', 'Created Successfully');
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
    public function edit(FooterColumnOne $footer_column_one):View
    {
        return view('admin.footer.column-one.edit', compact('footer_column_one'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FooterColumnOne $footer_column_one):RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        $footerColOne = $footer_column_one;
        $footerColOne->title = $request->title;
        $footerColOne->url = $request->url;
        $footerColOne->status = $request->status;
        $footerColOne->save();

        return redirect()->route('admin.footer-column-one.index')->with('success', 'Updated Successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FooterColumnOne $footer_column_one):Response
    {
        try {
            $footer_column_one->delete();
            notyf()->success('Deleted Successfully');
            return response(['message' => 'Deleted Successfully'], 200);
        } catch (Exception $e) {
            logger("Footer Column One Error >> " . $e);
            return response(['message' => 'Something went wrong'], 500);
        }
    }
}
