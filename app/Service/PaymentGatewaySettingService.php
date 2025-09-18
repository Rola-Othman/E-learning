<?php

namespace App\Service;

use App\Models\PaymentSetting;
use Illuminate\Support\Facades\Cache;

class PaymentGatewaySettingService
{
    // we have to create a provider to register this service
    /** get all payment gateway settings and store in cache */
    /** انا سويت سرفس تحمل اعدادت الدفع وتخزنها في الكاش بحيث اصير اقدر ارجعها في ملفات الكونفيج */
/** هنا ب الكاش راح يشيك ع الكي اذا في بيانات او لا اذا مافي راح يخزن بيانات اعدادات الدفع ب الكاش اذا في راح يرجع بس */
    function getSettings(): array{
        return Cache::rememberForever('gatewaySettings', function () {
            return PaymentSetting::pluck('value', 'key')->toarray();
        });
    }

    /** Setthe setting in config */
    function setGlobalSettings() {
        $settings = $this->getSettings();
        config()->set('gateway_settings', $settings);
    }
}
