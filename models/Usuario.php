<?php
/**
 * Model :: Usuario
 */
require_once __DIR__ . '/../core/Model.php';

class Usuario extends Model {
    protected string $table = 'usuarios_paintflow';

    public function findByLogin(string $login): ?array {
        return $this->queryOne("SELECT * FROM {$this->table} WHERE login = ? AND ativo = 1", [$login]);
    }

    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public function getAtivos(): array {
        return $this->findAll('ativo = 1', [], 'nome_completo ASC');
    }
}
