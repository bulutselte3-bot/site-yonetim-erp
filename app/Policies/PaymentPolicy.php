<?php

namespace App\Policies;

class PaymentPolicy extends SiteErpPolicy
{
    protected function permission(): string
    {
        return 'payments.manage';
    }
}
