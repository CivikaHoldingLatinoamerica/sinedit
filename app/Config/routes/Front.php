<?php

use CodeIgniter\Router\RouteCollection;

/**
 * agrupacion de rutas para la parte del backend
 * @var RouteCollection $routes
 */
//por integrar namespaces
$routes->group('/', ['namespace' => 'App\Controllers\Front'], function ($routes) {

     $routes->get('', 'DemoController::demo');

     $routes->get('registro_carga', 'RegistroCargaController::index');
     $routes->get('login', 'LoginController::index');

     $routes->get('dashboard/trabajador', 'DashboardController::trabajador');
     $routes->get('dashboard/rh', 'DashboardController::rh');
     $routes->get('dashboard/admin', 'DashboardController::admin');
     $routes->get('dashboard/root', 'DashboardController::root');
     $routes->get('dashboard/expediente', 'DashboardController::expediente');
     $routes->get('dashboard/admin/trabajadores', 'DashboardController::adminTrabajadores');
     $routes->get('dashboard/admin/solicitudes', 'DashboardController::adminSolicitudes');
     $routes->get('dashboard/admin/permisos', 'DashboardController::adminPermisos');
});
