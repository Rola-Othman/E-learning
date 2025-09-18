<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Exception;

class SocialLinkController extends Controller
{
    use FileUpload;
    /**
     * عرض صفحة وسائل التواصل
     * Display social links page
     * @return View
     */
    public function index(): View
    {
        $socialLinks = SocialLink::where('status', 1)->get();
        return view('admin.social-link.index', compact('socialLinks'));
    }

    /**
     * عرض فورم الاضافة 
     * Show Add form
     * @return View
     */
    public function create(): View
    {
        return view('admin.social-link.create');
    }

    /**
     * حفظ البيان
     * Sava data
     * @param Request $request
     *  @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'icon' => ['required', 'max:3000', 'image'],
            'url' => ['required', 'url'],
            'status' => ['nullable', 'boolean'],
        ]);
        $icon = $this->uploadFile($request->file('icon'));
        $social = new SocialLink();
        $social->icon = $icon;
        $social->url = $request->url;
        $social->status = $request->status ?? 0;
        $social->save();
        return redirect()->route('admin.social-link.index')->with('success', 'Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * /**
     * عرض فورم التعديل
     * display edit form
     * @param SocialLink $socialLink
     *  @return View
     */
    public function edit(SocialLink $socialLink): View
    {
        return view('admin.social-link.edit', compact('socialLink'));
    }

    /**
     * حفظ التغييرات
     * Sava Changes
     * @param SocialLink $socialLink
     * @param Request $request
     *  @return RedirectResponse
     */
    public function update(Request $request, SocialLink $socialLink): RedirectResponse
    {

        $request->validate([
            'icon' => ['nullable', 'max:3000', 'image'],
            'url' => ['required', 'url'],
            'status' => ['nullable', 'boolean'],
        ]);
        $social = $socialLink;

        if ($request->hasFile('icon')) {
            $icon = $this->uploadFile($request->file('icon'));
            $this->deleteFile($request->old_icon);
            $social->icon = $icon;
        }

        $social->url = $request->url;
        $social->status = $request->status ?? 0;
        $social->save();
        return redirect()->route('admin.social-link.index')->with('success', 'Created Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SocialLink $socialLink)
    {
        try {

            $this->deleteFile($socialLink->icon);
            $socialLink->delete();
            notyf()->success('Deleted Successfully');
            return response(['message' => 'Deleted Successfully'], 200);
        } catch (Exception $e) {
            logger("Social Link Error >> " . $e);
            return response(['message' => 'Something went wrong'], 500);
        }
    }
}
