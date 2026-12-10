<?php

namespace App\Controllers;

use App\Controllers\Frontend\LandingController;

class Home extends BaseController
{
    public function index(): string
    {
        return (new LandingController())->index();
    }
}
