<?php

namespace App\Policies;

class ResidentPolicy extends SiteErpPolicy
{
    protected function permission(): string
    {
        return 'residents.manage';
    }
}
