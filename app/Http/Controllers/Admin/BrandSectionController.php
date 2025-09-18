<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Exception;

class BrandSectionController extends Controller
{
    use FileUpload;
    /**
     * عرض قائمة البراند
     * display the brand page.
     */
    public function index()
    {
        $brands = Brand::all();
        return view('admin.sections.brand.index', compact('brands'));
    }

    /**
     * عرض فورم اضافة البراند
     * display the form to create a new brand.
     */
    public function create(): View
    {
        return view('admin.sections.brand.create');
    }

    /**
     * حفظ بيانات البراند
     * Store  brand
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'image' => ['required', 'image', 'max:3000'],
            'url' => ['required', 'url'],
            'status' => ['required', 'boolean'],
        ]);

        $image = $this->uploadFile($request->file('image'));

        $brand = new Brand();
        $brand->url = $request->url;
        $brand->status = $request->status;
        $brand->image =  $image;
        //dd($request->all());
        $brand->save();

        return redirect()->route('admin.brand-section.index')->with('success', 'Created successfully.');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand_section): View
    {
        return view('admin.sections.brand.edit', compact('brand_section'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand_section)
    {
        $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'url' => ['required', 'url'],
            'status' => ['required', 'boolean'],
        ]);

        $brand = $brand_section; //Brand::findOrFail($id);

        if ($request->hasFile('image')) {
            $image = $this->uploadFile($request->file('image'));
            $this->deleteFile($brand->image);
            $brand->image =  $image;
        }

        $brand->url = $request->url;
        $brand->status = $request->status;
        $brand->save();

        return redirect()->route('admin.brand-section.index')->with('success', 'Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand_section)
    {
        try {
            $this->deleteFile($brand_section->image);
            $brand_section->delete(); // حذف المستوى من قاعدة البيانات | delete recored
            notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف| Success delete message
            return response(['message' => 'Deleted Successfully'], 200); // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Brand Section Error >> " . $e); // تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);   // إرجاع استجابة بفشل العملية | Faild message
        }
    }
}
