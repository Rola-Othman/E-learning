<?php

namespace App\Providers;

use App\Service\PaymentGatewaySettingService;
use Illuminate\Support\ServiceProvider;

class PaymentGatewatSettingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentGatewaySettingService::class, function(){
            return new PaymentGatewaySettingService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
     $paymentGatewaySettingService = $this->app->make(PaymentGatewaySettingService::class);
     $paymentGatewaySettingService->setGlobalSettings();
    }
}
