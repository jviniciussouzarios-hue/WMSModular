<?php
/**
 * WMSModular :: Database Configuration
 * Conexão PDO centralizada — credenciais via .env
 */

// Carrega SecurityHelper e o .env antes de tudo
require_once __DIR__ . '/../core/SecurityHelper.php';
SecurityHelper::loadEnv(__DIR__ . '/../.env');

// Definir constantes a partir do .env (com fallback seguro)
define('DB_HOST',    getenv('DB_HOST')    ?: 'localhost');
define('DB_NAME',    getenv('DB_NAME')    ?: '');
define('DB_USER',    getenv('DB_USER')    ?: '');
define('DB_PASS',    getenv('DB_PASS')    ?: '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');
define('APP_ENV',    getenv('APP_ENV')    ?: 'production');
define('APP_SECRET', getenv('APP_SECRET') ?: bin2hex(random_bytes(16)));

// Timezone Brasil
date_default_timezone_set(getenv('TIMEZONE') ?: 'America/Sao_Paulo');

// Configurar exibição de erros baseada no ambiente
if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
    ini_set('log_errors', '1');
}

/**
 * Retorna instância PDO singleton
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        if (empty(DB_NAME) || empty(DB_USER)) {
            throw new RuntimeException('Configuração de banco de dados ausente. Verifique o arquivo .env');
        }
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Em produção: nunca expor detalhes ao usuário
            if (APP_ENV === 'development') {
                throw $e;
            }
            error_log('[WMS] Falha na conexão com banco de dados: ' . $e->getMessage());
            http_response_code(503);
            die('Serviço temporariamente indisponível. Tente novamente em instantes.');
        }
    }
    return $pdo;
}

/**
 * Auto-migration: executa o SQL se as tabelas ainda não existem
 */
function runMigrationIfNeeded(): void {
    try {
        $db = getDB();
        $check = $db->query("SHOW TABLES LIKE 'usuarios_paintflow'")->rowCount();
        if ($check === 0) {
            $sqlFile = __DIR__ . '/../migration_paintflow.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                $db->exec($sql);
            }
        }
    } catch (Exception $e) {
        error_log('[WMS] Migration error: ' . $e->getMessage());
    }
}

// Executa migration automaticamente na primeira carga
runMigrationIfNeeded();
