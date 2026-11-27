<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/praktikum', 'praktikum::index');
$routes->get('/praktikum/modul1', 'Praktikum::modul1');
$routes->get('/praktikum/modul2', 'Praktikum::modul2');
$routes->get('/praktikum/modul2/background', 'Praktikum::modul2_background');
$routes->get('/praktikum/modul3/ketiga', 'Praktikum::modul3_ketiga');
$routes->get('/praktikum/modul5/perulangan1', 'Praktikum::modul5_perulangan1');
$routes->get('/praktikum/modul6', 'Praktikum::modul6');
$routes->get('/praktikum/modul7', 'Praktikum::modul7');
$routes->post('/praktikum/modul7/biodata', 'Praktikum::modul7_biodata');
$routes->post('/praktikum/modul7/proses-text', 'Praktikum::modul7_proses_text');
$routes->post('/praktikum/modul7/login', 'Praktikum::modul7_login');
$routes->get('/praktikum/modul9', 'Praktikum::modul9');
$routes->post('/praktikum/modul9/login', 'Praktikum::modul9_login');
$routes->get('/praktikum/modul9/link1', 'Praktikum::modul9_link/1');
$routes->get('/praktikum/modul9/link2', 'Praktikum::modul9_link/2');
$routes->get('/praktikum/modul9/link3', 'Praktikum::modul9_link/3');
$routes->post('/praktikum/modul9/logout', 'Praktikum::modul9_logout');
$routes->get('/praktikum/modul10', 'Praktikum::modul10');
$routes->post('/praktikum/modul10/tambah', 'Praktikum::modul10_tambah');
$routes->get('/praktikum/modul10/edit/(:num)', 'Praktikum::modul10_edit/$1');
$routes->post('/praktikum/modul10/update', 'Praktikum::modul10_update');
$routes->post('/praktikum/modul10/hapus/(:num)', 'Praktikum::modul10_hapus/$1');
$routes->get('/about', 'about::index');
$routes->get('/login', 'auth::index');
