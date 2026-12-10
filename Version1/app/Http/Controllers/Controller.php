<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function __invoke(): View
    {
        return false;
    }
}
