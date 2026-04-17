<?php
/**
 * WMSModular :: Database Configuration
 * Conexão PDO centralizada + auto-migration
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'invphp');
define('DB_USER', 'root');
define('DB_PASS', 'SaborDev1234');
define('DB_CHARSET', 'utf8mb4');

// Timezone Brasil
date_default_timezone_set('America/Sao_Paulo');

/**
 * Retorna instância PDO singleton
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/**
 * Auto-migration: executa o SQL se as tabelas ainda não existem
 */
function runMigrationIfNeeded(): void {
    $db = getDB();
    $check = $db->query("SHOW TABLES LIKE 'usuarios_paintflow'")->rowCount();
    if ($check === 0) {
        $sqlFile = __DIR__ . '/../migration_paintflow.sql';
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            $db->exec($sql);
        }
    }
}

// Executa migration automaticamente na primeira carga
runMigrationIfNeeded();
