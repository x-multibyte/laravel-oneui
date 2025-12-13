<?php

namespace XMultibyte\OneUI\Facades;

use Illuminate\Support\Facades\Facade;

class OneUI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \XMultibyte\OneUI\OneUI::class;
    }
}
