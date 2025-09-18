<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CertificateBuilderUpdateRequest;
use App\Models\CertificateBuilder;
use App\Models\CertificateBuilderItem;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CertificateBuilderController extends Controller
{
    use FileUpload; // استخدام Trait لتحميل الملفات | import fileupload to use it
    /**
     * عرض صفحة الشهادات
     * Display Certificate page
     * @return View
     */
    function index(): View
    {
        $certificate = CertificateBuilder::first();
        $certificateItem = CertificateBuilderItem::all();
        return view('admin.certificate-builder.index', compact('certificate', 'certificateItem'));
    }

    /**
     * حفظ الشهادة
     * Save Certificate
     * @param CertificateBuilderUpdateRequest $request
     * @return RedirectResponse
     */
    function update(CertificateBuilderUpdateRequest $request): RedirectResponse
    {
        $data = [
            'title' => $request->title,
            'sub_title' => $request->subtitle,
            'description' => $request->description
        ];

        if ($request->hasFile('background')) {
            $background = $this->uploadFile($request->file('background')); // رفع الصورة | Upload image
            $data['background'] = $background;
        }

        if ($request->hasFile('signature')) {
            $signature = $this->uploadFile($request->file('signature')); // رفع الصورة | Upload image
            $data['signature'] = $signature;
        }

        CertificateBuilder::updateOrCreate(
            ['id' => 1],
            $data
        );
        notyf()->success('Updated Succfully');
        return redirect()->back();
    }

    /** 
     * حفظ مكان العنصر عند تغييره داخل الشهادة
     * Save element place when changed in certificate
     * @param Request $request
     * @return Response
     */
    function itemUpdate(Request $request): Response
    {
        $request->validate([
            'element_id' => ['required', 'in:title,subtitle,description,signature']
        ]);

        CertificateBuilderItem::updateOrCreate(
            [
                'element_id' => $request->element_id
            ],
            [
                'x_position' => $request->x_position,
                'y_position' => $request->y_position,

            ]
        );

        return response(['success'=>true]);
    }
}
