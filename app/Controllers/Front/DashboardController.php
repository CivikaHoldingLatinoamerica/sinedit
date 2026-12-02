<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function trabajador()
    {
        return view('front/dashboards/trabajador');
    }

    public function rh()
    {
        return view('front/dashboards/rh');
    }

    public function admin()
    {
        return view('front/dashboards/admin');
    }

    public function root()
    {
        return view('front/dashboards/root');
    }

    public function expediente()
    {
        return view('front/demo');
    }

    public function adminTrabajadores()
    {
        return view('front/dashboards/admin_trabajadores');
    }

    public function adminPermisos()
    {
        return view('front/dashboards/admin_permisos');
    }

    public function adminSolicitudes()
    {
        return view('front/dashboards/admin_solicitudes');
    }
}
