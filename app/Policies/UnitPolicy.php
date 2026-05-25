<?php

namespace App\Policies;

class UnitPolicy extends SiteErpPolicy
{
    protected function permission(): string
    {
        return 'units.manage';
    }
}
