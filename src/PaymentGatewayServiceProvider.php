<?php

namespace Yazhi\PaymentGateway;

use Illuminate\Support\ServiceProvider;

class PaymentGatewayServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/paymentgateway.php', 'paymentgateway');
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/paymentgateway.php' => config_path('paymentgateway.php'),
        ], 'paymentgateway-config');

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
    }
}
