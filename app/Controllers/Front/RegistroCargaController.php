<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;

class RegistroCargaController extends BaseController
{
    public function index()
    {
        return view('front/registro_carga');
    }
}