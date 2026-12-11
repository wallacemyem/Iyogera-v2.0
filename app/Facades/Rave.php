<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \App\Services\Rave
 */
class Rave extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Services\Rave::class;
    }
}
