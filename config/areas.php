<?php
/**
 * WMSModular :: Areas Config
 * Configuração de áreas e mapeamento por nivel de usuário
 */

return [
    'areas' => [
        'estoque' => [
            'id'          => 'estoque',
            'name'        => 'Estoque',
            'icon'        => '📦',
            'description' => 'Gestão de inventário e armazenagem',
            'color'       => '#38bdf8',
            'badge'       => 'Ativo',
            'locked'      => false,
            'niveis'      => ['operador', 'supervisor', 'master'],
            'items'       => [
                ['id' => 'estoque-dashboard',    'icon' => '📊', 'label' => 'Dashboard',     'page' => 'dashboard',     'action' => 'index'],
                ['id' => 'estoque-produtos',     'icon' => '📦', 'label' => 'Produtos',      'page' => 'produtos',      'action' => 'index'],
                ['id' => 'estoque-lotes',        'icon' => '🏷️', 'label' => 'Lotes / SKU',  'page' => 'lotes',         'action' => 'index'],
                ['id' => 'estoque-movimentacoes','icon' => '🔄', 'label' => 'Movimentações', 'page' => 'movimentacoes', 'action' => 'index'],
                ['id' => 'estoque-localizacoes', 'icon' => '📍', 'label' => 'Localizações',  'page' => 'localizacoes',  'action' => 'index'],
                ['id' => 'estoque-gantt',        'icon' => '📅', 'label' => 'Gantt Validade','page' => 'lotes',         'action' => 'gantt'],
            ],
        ],
        'picking' => [
            'id'          => 'picking',
            'name'        => 'Picking',
            'icon'        => '🎯',
            'description' => 'Coleta e separação de pedidos',
            'color'       => '#3b82f6',
            'badge'       => 'Em breve',
            'locked'      => true,
            'niveis'      => ['supervisor', 'master'],
            'items'       => [
                ['id' => 'picking-dashboard',    'icon' => '📊', 'label' => 'Dashboard Picking', 'page' => 'picking', 'action' => 'index'],
                ['id' => 'picking-pedidos',      'icon' => '📋', 'label' => 'Pedidos',           'page' => 'picking', 'action' => 'pedidos'],
                ['id' => 'picking-rotas',        'icon' => '🗺️', 'label' => 'Rotas',             'page' => 'picking', 'action' => 'rotas'],
                ['id' => 'picking-consolidacao', 'icon' => '📦', 'label' => 'Consolidação',      'page' => 'picking', 'action' => 'consolidacao'],
            ],
        ],
        'expedicao' => [
            'id'          => 'expedicao',
            'name'        => 'Expedição',
            'icon'        => '🚚',
            'description' => 'Embalagem e envio de produtos',
            'color'       => '#8b5cf6',
            'badge'       => 'Em breve',
            'locked'      => true,
            'niveis'      => ['supervisor', 'master'],
            'items'       => [
                ['id' => 'expedicao-dashboard', 'icon' => '📊', 'label' => 'Dashboard Expedição', 'page' => 'expedicao', 'action' => 'index'],
                ['id' => 'expedicao-packing',   'icon' => '📦', 'label' => 'Packing',             'page' => 'expedicao', 'action' => 'packing'],
                ['id' => 'expedicao-docking',   'icon' => '🚪', 'label' => 'Docking',             'page' => 'expedicao', 'action' => 'docking'],
                ['id' => 'expedicao-manifesto', 'icon' => '📄', 'label' => 'Manifestos',          'page' => 'expedicao', 'action' => 'manifesto'],
            ],
        ],
        'devolucao' => [
            'id'          => 'devolucao',
            'name'        => 'Devolução',
            'icon'        => '↩️',
            'description' => 'Gerenciamento de devoluções (RMA)',
            'color'       => '#ec4899',
            'badge'       => 'Em breve',
            'locked'      => true,
            'niveis'      => ['master'],
            'items'       => [
                ['id' => 'devolucao-dashboard',      'icon' => '📊', 'label' => 'Dashboard RMA',   'page' => 'devolucao', 'action' => 'index'],
                ['id' => 'devolucao-rmas',           'icon' => '📋', 'label' => 'RMAs',            'page' => 'devolucao', 'action' => 'rmas'],
                ['id' => 'devolucao-inspecao',       'icon' => '🔍', 'label' => 'Inspeção',        'page' => 'devolucao', 'action' => 'inspecao'],
                ['id' => 'devolucao-reprocessamento','icon' => '⚙️', 'label' => 'Reprocessamento', 'page' => 'devolucao', 'action' => 'reprocessamento'],
            ],
        ],
    ],

    // Itens globais (aparecem no rodapé do menu, independente da área)
    'global' => [
        ['id' => 'global-home',     'icon' => '🏠', 'label' => 'Tela Inicial',    'page' => 'home',     'action' => 'index', 'nivel_min' => 'operador'],
        ['id' => 'global-usuarios', 'icon' => '👤', 'label' => 'Usuários',        'page' => 'usuarios', 'action' => 'index', 'nivel_min' => 'master'],
        ['id' => 'global-logout',   'icon' => '⏻',  'label' => 'Sair do sistema', 'page' => 'auth',     'action' => 'logout','nivel_min' => 'operador'],
    ],
];
