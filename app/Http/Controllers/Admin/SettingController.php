<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    use FileUpload;
    /**
     * عرض صفحة الاعدادات | Display the settings page.
     * @return View
     */
    function index(): View
    {
        return view('admin.settings.general-settings');
    }

    /**
     * تحديث الاعدادات العامة | Update general settings.
     * @param Request $request
     * @return RedirectResponse
     */
    function updateGeneralSetting(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'site_name' => ['required'],
            'phone' => ['nullable'],
            // 'email' => ['required', 'email'],
            'location' => ['nullable'],
            'default_currency' => ['required'],
            'currency_icon' => ['required'],
        ]);
        //dd($validatedData);
        foreach ($validatedData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget('settings'); // Clear the cache for payment settings
        notyf()->success('Updated successfully');
        return redirect()->back();
    }

    /**
     * عرض صفحة العمولات | display the commission page.
     * @return View
     */
    function commissionSettingIndex(): View
    {
        return view('admin.settings.commission-settings');
    }

    /**
     * تحديث العمولة | Update commission.
     * @param Request $request
     * @return RedirectResponse
     */
    function updateCommissionSetting(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'commission_rate' => ['required', 'numeric']
        ]);
        foreach ($validatedData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget('settings'); // Clear the cache for payment settings
        notyf()->success('Updated successfully');
        return redirect()->back();
    }

    /**
     * عرض اعدادت smtp | Display Smtp Setting
     * @return view
     */
    function smtpSetting()
    {
        return view('admin.settings.SMTP-settings');
    }
    /**
     * تحديث اعدادت smtp | Update smtp setting.
     * @param Request $request
     * @return RedirectResponse
     */
    function updateSmtpSetting(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'sender_email' => ['required', 'email', 'max:255'],
            'receiver_email' => ['required', 'email', 'max:255'],
            'mail_mailer' => ['required', 'string', 'max:255'],
            'mail_host' => ['required', 'string', 'max:255'],
            'mail_port' => ['required', 'numeric'],
            //'mail_port' => ['required', 'string', 'max:255'],
            'mail_username' => ['required', 'string', 'max:255'],
            'mail_password' => ['required', 'string', 'max:255'],
            'mail_encryption' => ['required', 'string', 'max:255'],
            'mail_queue' => ['required', 'boolean'],
        ]);
        foreach ($validatedData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget('settings'); // Clear the cache for payment settings
        notyf()->success('Updated successfully');
        return redirect()->back();
    }
    /**
     * عرض اللوجو smtp | Display logo Setting
     * @return view
     */
    function LogoSettingIndex()
    {
        return view('admin.settings.logo-settings');
    }

    /**
     * تحديث اعدادت smtp | Update smtp setting.
     * @param Request $request
     * @return RedirectResponse
     */
    function updateLogoSetting(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'site_logo' => ['nullable', 'image', 'max:3000'],
            'site_footer_logo' => ['nullable', 'image', 'max:3000'],
            'site_favicon' => ['nullable', 'image', 'max:3000'],
            'site_breadcrumb' => ['nullable', 'image', 'max:3000'],
        ]);

        if ($request->hasFile('site_logo')) {
            $validatedData['site_logo'] = $this->uploadFile($request->file('site_logo'));
            $this->deleteFile(config('settings.site_logo'));
        }
        if ($request->hasFile('site_footer_logo')) {
            $validatedData['site_footer_logo'] = $this->uploadFile($request->file('site_footer_logo'));
            $this->deleteFile(config('settings.site_footer_logo'));
        }
        if ($request->hasFile('site_favicon')) {
            $validatedData['site_favicon'] = $this->uploadFile($request->file('site_favicon'));
            $this->deleteFile(config('settings.site_favicon'));
        }
        if ($request->hasFile('site_breadcrumb')) {
            $this->deleteFile(config('settings.site_breadcrumb'));
            $validatedData['site_breadcrumb'] = $this->uploadFile($request->file('site_breadcrumb'));
        }

        foreach ($validatedData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Cache::forget('settings'); // Clear the cache for payment settings
        notyf()->success('Updated successfully');
        return redirect()->back();
    }
}
