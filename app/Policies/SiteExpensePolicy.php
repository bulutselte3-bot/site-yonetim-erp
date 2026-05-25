<?php

namespace App\Policies;

class SiteExpensePolicy extends SiteErpPolicy
{
    protected function permission(): string
    {
        return 'expenses.manage';
    }
}
