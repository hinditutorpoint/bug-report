<?php
namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class MyServiceFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'myservice'; // ye wo key hai jo service provider me bind kiya
    }
}
