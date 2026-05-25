<?php

namespace App\Policies;

class ChargeRunPolicy extends SiteErpPolicy
{
    protected function permission(): string
    {
        return 'charges.manage';
    }
}
