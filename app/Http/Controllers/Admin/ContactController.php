<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Http\Response;

class ContactController extends Controller
{
    use FileUpload;
    /**
     *  عرض اضافة معلومات لصفحة اتصل بنا | Show the contact page
     *  @return View
     */
    public function index(): View
    {
        $contactCards = Contact::all();
        return view('admin.contact.index', compact('contactCards'));
    }

    /**
     * عرض صفحة انشاء معلومات لصفحة اتصل بنا | Show the form for creating a new contact information
     * @return View
     */
    public function create(): View
    {
        return view('admin.contact.create');
    }

    /**
     * حفظ معلومات صفحة اتصل بنا | Store a newly created contact information in storage
     * @param Request $request
     * 
     */
    public function store(Request $request)
    {
        $request->validate([
            'icon' => ['required', 'image', 'max:3000'],
            'title' => ['required', 'string', 'max:3000'],
            'line_one' => ['nullable', 'string', 'max:3000'],
            'line_two' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', 'boolean'],
        ]);
        $icon = $this->uploadFile($request->file('icon'));
        $contact = new Contact();
        $contact->icon = $icon;
        $contact->title = $request->title;
        $contact->line_one = $request->line_one;
        $contact->line_two = $request->line_two;
        $contact->status = $request->status;
        $contact->save();
        return redirect()->route('admin.contact.index')->with('success', 'Created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * عرض فورم التعديل اتصل بنا | Display edit form for contact us
     * @return View
     * @param Contact $contact
     */
    public function edit(Contact $contact): View
    {
        return view('admin.contact.edit', compact('contact'));
    }

/**
     * حفظ التعديلات| Save Changes
     * @return RedirectResponse
     * @param Request $request
     * @param Contact $contact
     */
    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $request->validate([
            'icon' => ['nullable', 'image', 'max:3000'],
            'title' => ['required', 'string', 'max:3000'],
            'line_one' => ['nullable', 'string', 'max:3000'],
            'line_two' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('icon')) {
            $icon = $this->uploadFile($request->file('icon'));
            $this->deleteFile($contact->icon);
            $contact->icon =  $icon;
        }

        $contact->title = $request->title;
        $contact->line_one = $request->line_one;
        $contact->line_two = $request->line_two;
        $contact->status = $request->status;
        $contact->save();

        return redirect()->route('admin.contact.index')->with('success', 'Updated successfully.');
    }

    /**
     * حذف البيان | Delete data
     * @return Response 
     * @param Contact $contact
     */
    public function destroy(Contact $contact):Response
    {
        try {
            $this->deleteFile($contact->icon);
            $contact->delete(); // حذف المستوى من قاعدة البيانات | delete recored
            notyf()->success('Deleted Successfully'); // رسالة نجاح الحذف| Success delete message
            return response(['message' => 'Deleted Successfully'], 200); // إرجاع استجابة بنجاح العملية |  Success update message
        } catch (Exception $e) {
            logger("Brand Section Error >> " . $e); // تسجيل الخطأ في السجل | log error 
            return response(['message' => 'Something went wrong'], 500);   // إرجاع استجابة بفشل العملية | Faild message
        }
    }
}
