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
            'icon'        => '<span class="material-symbols-outlined">inventory_2</span>',
            'description' => 'Gestão de inventário e armazenagem',
            'color'       => '#38bdf8',
            'badge'       => 'Ativo',
            'locked'      => false,
            'niveis'      => ['operador', 'supervisor', 'master'],
            'items'       => [
                ['id' => 'estoque-dashboard',    'icon' => '<span class="material-symbols-outlined">bar_chart</span>', 'label' => 'Dashboard',     'page' => 'dashboard',     'action' => 'index'],
                ['id' => 'estoque-produtos',     'icon' => '<span class="material-symbols-outlined">category</span>', 'label' => 'Produtos',      'page' => 'produtos',      'action' => 'index'],
                ['id' => 'estoque-lotes',        'icon' => '<span class="material-symbols-outlined">style</span>', 'label' => 'Lotes / SKU',  'page' => 'lotes',         'action' => 'index'],
                ['id' => 'estoque-movimentacoes','icon' => '<span class="material-symbols-outlined">sync_alt</span>', 'label' => 'Movimentações', 'page' => 'movimentacoes', 'action' => 'index'],
                ['id' => 'estoque-localizacoes', 'icon' => '<span class="material-symbols-outlined">location_on</span>', 'label' => 'Localizações',  'page' => 'localizacoes',  'action' => 'index'],
                ['id' => 'estoque-gantt',        'icon' => '<span class="material-symbols-outlined">calendar_month</span>', 'label' => 'Gantt Validade','page' => 'lotes',         'action' => 'gantt'],
            ],
        ],
        'picking' => [
            'id'          => 'picking',
            'name'        => 'Picking',
            'icon'        => '<span class="material-symbols-outlined">ads_click</span>',
            'description' => 'Coleta e separação de pedidos',
            'color'       => '#3b82f6',
            'badge'       => 'Em breve',
            'locked'      => true,
            'niveis'      => ['supervisor', 'master'],
            'items'       => [
                ['id' => 'picking-dashboard',    'icon' => '<span class="material-symbols-outlined">monitoring</span>', 'label' => 'Dashboard Picking', 'page' => 'picking', 'action' => 'index'],
                ['id' => 'picking-pedidos',      'icon' => '<span class="material-symbols-outlined">assignment</span>', 'label' => 'Pedidos',           'page' => 'picking', 'action' => 'pedidos'],
                ['id' => 'picking-rotas',        'icon' => '<span class="material-symbols-outlined">route</span>', 'label' => 'Rotas',             'page' => 'picking', 'action' => 'rotas'],
                ['id' => 'picking-consolidacao', 'icon' => '<span class="material-symbols-outlined">layers</span>', 'label' => 'Consolidação',      'page' => 'picking', 'action' => 'consolidacao'],
            ],
        ],
        'expedicao' => [
            'id'          => 'expedicao',
            'name'        => 'Expedição',
            'icon'        => '<span class="material-symbols-outlined">local_shipping</span>',
            'description' => 'Embalagem e envio de produtos',
            'color'       => '#8b5cf6',
            'badge'       => 'Em breve',
            'locked'      => true,
            'niveis'      => ['supervisor', 'master'],
            'items'       => [
                ['id' => 'expedicao-dashboard', 'icon' => '<span class="material-symbols-outlined">pie_chart</span>', 'label' => 'Dashboard Expedição', 'page' => 'expedicao', 'action' => 'index'],
                ['id' => 'expedicao-packing',   'icon' => '<span class="material-symbols-outlined">inventory</span>', 'label' => 'Packing',             'page' => 'expedicao', 'action' => 'packing'],
                ['id' => 'expedicao-docking',   'icon' => '<span class="material-symbols-outlined">door_open</span>', 'label' => 'Docking',             'page' => 'expedicao', 'action' => 'docking'],
                ['id' => 'expedicao-manifesto', 'icon' => '<span class="material-symbols-outlined">description</span>', 'label' => 'Manifestos',          'page' => 'expedicao', 'action' => 'manifesto'],
            ],
        ],
        'devolucao' => [
            'id'          => 'devolucao',
            'name'        => 'Devolução',
            'icon'        => '<span class="material-symbols-outlined">undo</span>',
            'description' => 'Gerenciamento de devoluções (RMA)',
            'color'       => '#ec4899',
            'badge'       => 'Em breve',
            'locked'      => true,
            'niveis'      => ['master'],
            'items'       => [
                ['id' => 'devolucao-dashboard',      'icon' => '<span class="material-symbols-outlined">analytics</span>', 'label' => 'Dashboard RMA',   'page' => 'devolucao', 'action' => 'index'],
                ['id' => 'devolucao-rmas',           'icon' => '<span class="material-symbols-outlined">assignment_return</span>', 'label' => 'RMAs',            'page' => 'devolucao', 'action' => 'rmas'],
                ['id' => 'devolucao-inspecao',       'icon' => '<span class="material-symbols-outlined">search</span>', 'label' => 'Inspeção',        'page' => 'devolucao', 'action' => 'inspecao'],
                ['id' => 'devolucao-reprocessamento','icon' => '<span class="material-symbols-outlined">recycling</span>', 'label' => 'Reprocessamento', 'page' => 'devolucao', 'action' => 'reprocessamento'],
            ],
        ],
    ],

    // Itens globais (aparecem no rodapé do menu, independente da área)
    'global' => [
        ['id' => 'global-home',     'icon' => '<span class="material-symbols-outlined">home</span>', 'label' => 'Tela Inicial',    'page' => 'home',     'action' => 'index', 'nivel_min' => 'operador'],
        ['id' => 'global-usuarios', 'icon' => '<span class="material-symbols-outlined">group</span>', 'label' => 'Usuários',        'page' => 'usuarios', 'action' => 'index', 'nivel_min' => 'master'],
        ['id' => 'global-logout',   'icon' => '<span class="material-symbols-outlined">logout</span>',  'label' => 'Sair do sistema', 'page' => 'auth',     'action' => 'logout','nivel_min' => 'operador'],
    ],
];
