<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactSettingController extends Controller
{
    use FileUpload;
    /**
     * عرض فورم اضافة اعدادت اتصل بنا | display adding form for contact setting
     * @return View
     */
    public function index(): View
    {
        $contact_setting = ContactSetting::first();
        return view('admin.contact.contact-setting.index', compact('contact_setting'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * حفظ او انشاء اعدادت اتصل بنا | save or create contact us setting
     * @return RedirectResponse
     * @param Request $request
     * @param ContactSetting $contact_setting
     */
    public function store(Request $request, ContactSetting $contact_setting): RedirectResponse
    {
        $validatedData = $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'map_url' => ['nullable', 'url'],
        ]);
        if ($request->hasFile('image')) {
            $image = $this->uploadFile($request->file('image'));
            $validatedData['image'] = $image;
            $this->deleteFile($request->old_image);
        }

        ContactSetting::updateOrCreate(
            [
                'id' => 1
            ],
            $validatedData
        );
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
