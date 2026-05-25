<?php

namespace App\Policies;

class ExpenseBillPolicy extends SiteErpPolicy
{
    protected function permission(): string
    {
        return 'charges.manage';
    }
}
