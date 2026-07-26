<?php

use App\Controllers\Crud;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', static function () {
    return redirect()->to(site_url('crud'));
});

$routes->get('crud', [Crud::class, 'index']);
$routes->match(['get', 'post'], 'crud/tambah', [Crud::class, 'tambah']);
$routes->get('crud/edit/(:segment)', [Crud::class, 'edit/$1']);
$routes->post('crud/editan', [Crud::class, 'editan']);
$routes->get('crud/hapus/(:segment)', [Crud::class, 'hapus/$1']);

?>