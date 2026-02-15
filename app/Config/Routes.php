<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route: langsung ke Dashboard
$routes->get('/', 'Dashboard::index');

// Dashboard
$routes->get('dashboard', 'Dashboard::index');

// CRUD routes tanpa filter login
$routes->get('atleta', 'Atleta::index');
$routes->get('atleta/add', 'Atleta::add');
$routes->post('atleta/store', 'Atleta::store');
$routes->get('atleta/edit/(:num)', 'Atleta::edit/$1');
$routes->post('atleta/update/(:num)', 'Atleta::update/$1');
$routes->get('atleta/delete/(:num)', 'Atleta::delete/$1');

$routes->get('dojo', 'Dojo::index');
$routes->get('dojo/add', 'Dojo::add');
$routes->post('dojo/store', 'Dojo::store');
$routes->get('dojo/edit/(:num)', 'Dojo::edit/$1');
$routes->post('dojo/update/(:num)', 'Dojo::update/$1');
$routes->get('dojo/delete/(:num)', 'Dojo::delete/$1');

$routes->get('treinador', 'Treinador::index');
$routes->get('treinador/add', 'Treinador::add');
$routes->post('treinador/store', 'Treinador::store');
$routes->get('treinador/edit/(:num)', 'Treinador::edit/$1');
$routes->post('treinador/update/(:num)', 'Treinador::update/$1');
$routes->get('treinador/delete/(:num)', 'Treinador::delete/$1');

$routes->get('competisaun', 'Competisaun::index');
$routes->get('competisaun/add', 'Competisaun::add');
$routes->post('competisaun/store', 'Competisaun::store');
$routes->get('competisaun/edit/(:num)', 'Competisaun::edit/$1');
$routes->post('competisaun/update/(:num)', 'Competisaun::update/$1');
$routes->get('competisaun/delete/(:num)', 'Competisaun::delete/$1');

$routes->get('participacao', 'Participacao::index');
$routes->get('participacao/add', 'Participacao::add');
$routes->post('participacao/store', 'Participacao::store');
$routes->get('participacao/edit/(:num)', 'Participacao::edit/$1');
$routes->post('participacao/update/(:num)', 'Participacao::update/$1');
$routes->get('participacao/delete/(:num)', 'Participacao::delete/$1');

$routes->get('ezame_kyu', 'EzameKyu::index');
$routes->get('ezame_kyu/add', 'EzameKyu::add');
$routes->post('ezame_kyu/store', 'EzameKyu::store');
$routes->get('ezame_kyu/edit/(:num)', 'EzameKyu::edit/$1');
$routes->post('ezame_kyu/update/(:num)', 'EzameKyu::update/$1');
$routes->get('ezame_kyu/delete/(:num)', 'EzameKyu::delete/$1');


// User routes (read-only)
$routes->get('user/atleta', 'UserController::atletaIndex');
// $routes->get('user/dojo', 'UserController::dojoIndex');
// $routes->get('user/treinador', 'UserController::treinadorIndex');
// $routes->get('user/competisaun', 'UserController::competisaunIndex');
// $routes->get('user/participacao', 'UserController::participacaoIndex');
// $routes->get('user/ezame', 'UserController::ezameIndex');
// $routes->get('user/lup', 'UserController::lupIndex');


$routes->get('dashboard', 'Atletalup::dashboard');
$routes->get('atletalup', 'Atletalup::index');
$routes->get('atletalup/add', 'Atletalup::add');
$routes->post('atletalup/save', 'Atletalup::save');
$routes->get('atletalup/edit/(:num)', 'Atletalup::edit/$1');
$routes->post('atletalup/update/(:num)', 'Atletalup::update/$1');
$routes->get('atletalup/delete/(:num)', 'Atletalup::delete/$1');


// Login routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/attemptLogin', 'Auth::attemptLogin');
$routes->get('auth/logout', 'Auth::logout');

// Dojo route (protected)
$routes->get('dojo', 'Dojo::index', ['filter' => 'admin']);

