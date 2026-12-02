<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;

class LoginController extends BaseController
{
    public function index()
    {
        return view('front/login');
    }
}