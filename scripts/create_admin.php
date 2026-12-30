<?php
/**
 * Configure the reserved administrator for a new installation.
 * Explicit --rotate is required for an existing active administrator.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$rotate = in_array('--rotate', $argv, true);
try {
    $pdo = getDB();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT id, login, ativo, nivel FROM usuarios_paintflow WHERE id = 1 FOR UPDATE');
    $stmt->execute();
    $user = $stmt->fetch();
    if (!$user || $user['login'] !== 'admin' || $user['nivel'] !== 'master') {
        throw new RuntimeException('Reserved administrator does not match the expected identity. No changes made.');
    }
    if ((int)$user['ativo'] === 1 && !$rotate) {
        throw new RuntimeException('Admin is already active. Use --rotate only to intentionally replace its password.');
    }

    $password = bin2hex(random_bytes(24));
    $hash = password_hash($password, PASSWORD_BCRYPT);
    if ($hash === false) {
        throw new RuntimeException('Password hashing failed.');
    }
    $update = $pdo->prepare('UPDATE usuarios_paintflow SET senha_hash = ?, ativo = 1 WHERE id = 1');
    $update->execute([$hash]);
    $pdo->commit();
    fwrite(STDOUT, "Administrator configured. Store the following password securely; it is shown only once.\n");
    fwrite(STDOUT, "Login: admin\nPassword: " . $password . "\n");
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Administrator setup failed: " . $e->getMessage() . "\n");
    exit(1);
}
