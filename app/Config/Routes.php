<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'BukuTamu::index');
$routes->post('/simpan', 'BukuTamu::simpan');