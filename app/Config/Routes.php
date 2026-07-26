<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/halodunia', 'HelloWorld::halodunia');
// Rute untuk menampilkan halaman form (HTTP GET)
$routes->get('/tugas-form', 'TugasController::index');

// Rute untuk memproses data yang dikirim dari form (HTTP POST)
$routes->post('/tugas-submit', 'TugasController::prosesForm');
$routes->get('/latihanview', 'HelloWorld::index');

// Tambahkan baris ini agar saat buka localhost:8080 langsung otomatis mengarah ke profil
$routes->get('/', 'PortoController::profil');

// Baris profil & skill disesuaikan (hilangkan tanda slash '/' di depan nama route agar standar CI4)
$routes->get('profil', 'PortoController::profil');
$routes->get('skill', 'PortoController::skill');


$routes->get('/crud', 'Crud::index');

$routes->get('/crud/tambah', 'Crud::tambah');
$routes->post('/crud/tambah', 'Crud::tambah');

$routes->get('/crud/edit/(:segment)', 'Crud::edit/$1');
$routes->post('/crud/update', 'Crud::update');

$routes->get('/crud/delete/(:segment)', 'Crud::delete/$1');

$routes->get('/CRUD/edit/(:num)', 'CRUD::edit/$1');
$routes->post('/CRUD/update', 'CRUD::update');