<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('empleados','EmpleadoController::index');
$routes->post('agregarEmpleado','EmpleadoController::agregarEmpleado');
$routes->get('eliminar_empleado/(:num)','EmpleadoController::eliminar/$1');
$routes->get('buscar_empleado/(:num)','EmpleadoController::buscar/$1');
$routes->post('editar_empleado','EmpleadoController::editar');


$routes->get('marcas','MarcasController::index');
$routes->post('agregarMarca','MarcasController::agregarMarca');


$routes->get('usuarios','UsuarioController::index');
$routes->get('eliminar_usuario/(:num)','UsuarioController::eliminar/$1');
$routes->post('agregarUsuario','UsuarioController::agregarUsuario');
$routes->post('editar_usuario','UsuarioController::editar');
$routes->get('buscar_usuario/(:num)','UsuarioController::buscar/$1');

