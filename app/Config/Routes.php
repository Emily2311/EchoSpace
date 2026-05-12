<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AuthController::login');

$routes->get('/login', 'AuthController::login');
$routes->post('/autenticar', 'AuthController::autenticar');

$routes->get('/cadastro', 'AuthController::cadastro');
$routes->post('/salvar-cadastro', 'AuthController::salvarCadastro');

$routes->get('/logout', 'AuthController::logout');

$routes->get('/test', 'TestController::index');
$routes->get('/feed', 'PostController::index');
$routes->post('/postar', 'PostController::salvar');
$routes->get('/postagem/excluir/(:num)', 'PostController::excluir/$1');

$routes->get('/perfil/(:num)', 'PerfilController::index/$1');
$routes->post('/perfil/uploadFoto', 'PerfilController::uploadFoto');

$routes->get('/like/toggle/(:num)', 'LikeController::toggle/$1');

$routes->post('/postagem/salvar', 'PostagemController::salvar');