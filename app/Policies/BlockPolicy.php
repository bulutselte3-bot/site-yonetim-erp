<?php

namespace App\Policies;

class BlockPolicy extends SiteErpPolicy
{
    protected function permission(): string
    {
        return 'blocks.manage';
    }
}
