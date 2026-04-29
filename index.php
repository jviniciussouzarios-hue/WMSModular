<?php
/**
 * WMSModular :: Entry Point
 * Todas as requisições passam por aqui
 */

require_once __DIR__ . '/core/Router.php';

$router = new Router();

// Registrar rotas → Controller
$router->register('login',         'AuthController');
$router->register('auth',          'AuthController');
$router->register('home',          'HomeController');       // ← Tela inicial
$router->register('dashboard',     'DashboardController');
$router->register('produtos',      'ProdutoController');
$router->register('lotes',         'LoteController');
$router->register('movimentacoes', 'MovimentacaoController');
$router->register('localizacoes',  'LocalizacaoController');
$router->register('usuarios',      'UsuarioController');
$router->register('api',           'ApiController');

$router->dispatch();

