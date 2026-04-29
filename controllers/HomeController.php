<?php
/**
 * WMSModular :: Home Controller
 * Tela inicial após login — hub de seleção de áreas
 */
class HomeController extends Controller {

    public function index(): void {
        $this->requireAuth();
        $areasConfig = require __DIR__ . '/../config/areas.php';

        $hierarchy  = ['operador' => 1, 'supervisor' => 2, 'master' => 3];
        $userRank   = $hierarchy[$_SESSION['user_nivel'] ?? 'operador'] ?? 1;

        // Preparar áreas com info de acesso para a view
        $areas = [];
        foreach ($areasConfig['areas'] as $areaId => $area) {
            $minNivel  = $area['niveis'][0] ?? 'operador';
            $minRank   = $hierarchy[$minNivel] ?? 1;
            $hasNivel  = ($userRank >= $minRank);
            $isLocked  = (bool)($area['locked'] ?? true);
            // Só pode entrar se tem nível E a área não está bloqueada
            $canEnter  = $hasNivel && !$isLocked;
            $firstItem = $area['items'][0] ?? null;
            $firstUrl  = $firstItem
                ? "/WMSModular/?page={$firstItem['page']}&action={$firstItem['action']}"
                : '/WMSModular/?page=dashboard';
            $areas[$areaId] = array_merge($area, [
                'has_access' => $canEnter,
                'first_page' => $firstUrl,
            ]);
        }

        $this->renderPartial('home/index', [
            'areas'      => $areas,
            'userNome'   => $_SESSION['user_nome']  ?? 'Usuário',
            'userNivel'  => $_SESSION['user_nivel'] ?? 'operador',
            'csrf_token' => SecurityHelper::generateCsrfToken(),
        ]);
    }
}
