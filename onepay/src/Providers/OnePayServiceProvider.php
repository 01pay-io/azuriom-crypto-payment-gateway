<?php

namespace Azuriom\Plugin\OnePay\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Plugin\OnePay\Payment\OnePayMethod;

class OnePayServiceProvider extends BasePluginServiceProvider
{
    public function boot(): void
    {
        $this->loadViews();
        // Adds "01Pay" to Shop → Gateways. Needs the Shop plugin.
        if (function_exists('payment_manager')) {
            payment_manager()->registerPaymentMethod('onepay', OnePayMethod::class);
        }
    }
}
