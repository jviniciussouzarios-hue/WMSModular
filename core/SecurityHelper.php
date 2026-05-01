<?php
/**
 * WMSModular :: Security Helper
 * Funções centralizadas de segurança
 */

class SecurityHelper {

    // =====================================================
    // CSRF TOKEN
    // =====================================================

    /**
     * Gera ou retorna o token CSRF da sessão atual
     */
    public static function generateCsrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Valida o token CSRF enviado no POST
     * Encerra a execução com 403 se inválido
     */
    public static function validateCsrfToken(): void {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die(json_encode(['error' => 'Token CSRF inválido. Recarregue a página e tente novamente.']));
        }
    }

    // =====================================================
    // RATE LIMITING (via sessão — sem Redis/Memcached)
    // =====================================================

    /**
     * Verifica limite de tentativas por chave
     * @param string $key       Chave única (ex: "login_192.168.1.1")
     * @param int    $max       Máximo de tentativas
     * @param int    $window    Janela em segundos (padrão: 15 minutos)
     * @return bool             true = bloqueado
     */
    public static function isRateLimited(string $key, int $max = 5, int $window = 900): bool {
        $now = time();
        $sessionKey = 'rl_' . md5($key);

        if (!isset($_SESSION[$sessionKey])) {
            $_SESSION[$sessionKey] = ['count' => 0, 'first_attempt' => $now, 'blocked_until' => 0];
        }

        $data = &$_SESSION[$sessionKey];

        // Se ainda está no período de bloqueio
        if ($data['blocked_until'] > $now) {
            return true;
        }

        // Janela expirou — resetar
        if (($now - $data['first_attempt']) > $window) {
            $data = ['count' => 0, 'first_attempt' => $now, 'blocked_until' => 0];
        }

        return false;
    }

    /**
     * Registra uma tentativa falha
     */
    public static function recordFailedAttempt(string $key, int $max = 5, int $window = 900): void {
        $now = time();
        $sessionKey = 'rl_' . md5($key);

        if (!isset($_SESSION[$sessionKey])) {
            $_SESSION[$sessionKey] = ['count' => 0, 'first_attempt' => $now, 'blocked_until' => 0];
        }

        $data = &$_SESSION[$sessionKey];
        $data['count']++;

        if ($data['count'] >= $max) {
            $data['blocked_until'] = $now + $window;
        }
    }

    /**
     * Reseta contagem de tentativas (após login bem-sucedido)
     */
    public static function clearRateLimit(string $key): void {
        $sessionKey = 'rl_' . md5($key);
        unset($_SESSION[$sessionKey]);
    }

    /**
     * Retorna segundos restantes do bloqueio (0 = não bloqueado)
     */
    public static function getRateLimitSecondsRemaining(string $key): int {
        $sessionKey = 'rl_' . md5($key);
        if (!isset($_SESSION[$sessionKey])) return 0;
        $remaining = $_SESSION[$sessionKey]['blocked_until'] - time();
        return max(0, (int)$remaining);
    }

    // =====================================================
    // API RATE LIMITING (100 req/min por sessão)
    // =====================================================

    /**
     * Verifica rate limit geral de API (requests por minuto)
     * Retorna true se o limite foi excedido (bloquear)
     *
     * @param int $maxRequests  Máximo de requisições permitidas na janela
     * @param int $windowSecs   Janela de tempo em segundos
     * @return bool             true = limite excedido, bloquear
     */
    public static function checkApiRateLimit(int $maxRequests = 100, int $windowSecs = 60): bool {
        $now = time();
        $key = 'api_rl';

        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['timestamps' => [], 'blocked_until' => 0];
        }

        $data = &$_SESSION[$key];

        // Se bloqueado, verifica se o período expirou
        if ($data['blocked_until'] > $now) {
            return true;
        }

        // Remove timestamps fora da janela
        $cutoff = $now - $windowSecs;
        $data['timestamps'] = array_values(
            array_filter($data['timestamps'], fn(int $ts) => $ts > $cutoff)
        );

        // Registra timestamp atual
        $data['timestamps'][] = $now;

        // Verifica se excedeu o limite
        if (count($data['timestamps']) > $maxRequests) {
            $data['blocked_until'] = $now + $windowSecs;
            return true;
        }

        return false;
    }

    /**
     * Responde com 429 (Too Many Requests) se o rate limit foi excedido
     */
    public static function enforceApiRateLimit(int $maxRequests = 100, int $windowSecs = 60): void {
        if (self::checkApiRateLimit($maxRequests, $windowSecs)) {
            http_response_code(429);
            header('Retry-After: ' . $windowSecs);
            die(json_encode([
                'error' => 'Muitas requisições. Tente novamente em ' . $windowSecs . ' segundos.',
                'retry_after' => $windowSecs,
            ], JSON_UNESCAPED_UNICODE));
        }
    }

    // =====================================================
    // SANITIZAÇÃO DE AUDIT LOG
    // =====================================================

    /**
     * Remove campos sensíveis antes de serializar para o log
     */
    public static function sanitizeForAudit(array $data): string {
        $sensitiveKeys = ['senha', 'password', 'senha_hash', 'csrf_token', 'token', 'secret', 'pass'];
        $clean = array_filter(
            $data,
            fn($key) => !in_array(strtolower($key), $sensitiveKeys, true),
            ARRAY_FILTER_USE_KEY
        );
        return json_encode($clean, JSON_UNESCAPED_UNICODE);
    }

    // =====================================================
    // HTTP SECURITY HEADERS
    // =====================================================

    /**
     * Define headers de segurança HTTP
     * Chamado no construtor do Controller base
     */
    public static function setSecurityHeaders(): void {
        // Previne clickjacking
        header('X-Frame-Options: DENY');

        // Previne MIME-type sniffing
        header('X-Content-Type-Options: nosniff');

        // Previne XSS básico (browsers legados)
        header('X-XSS-Protection: 1; mode=block');

        // Content Security Policy
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.gstatic.com",
            "font-src 'self' https://fonts.gstatic.com",
            "img-src 'self' data:",
            "connect-src 'self'",
            "frame-ancestors 'none'",
        ]);
        header("Content-Security-Policy: {$csp}");

        // HTTPS obrigatório em produção
        $env = getenv('APP_ENV') ?: 'development';
        if ($env === 'production') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
        }

        // Referrer policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }

    // =====================================================
    // CARREGADOR DE .env
    // =====================================================

    /**
     * Carrega variáveis do arquivo .env na raiz do projeto
     * Deve ser chamado UMA vez no bootstrap (database.php)
     */
    public static function loadEnv(string $path): void {
        if (!file_exists($path)) return;

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (str_starts_with($line, '#') || !str_contains($line, '=')) continue;

            [$key, $value] = explode('=', $line, 2);
            $key   = trim($key);
            $value = trim($value);

            if (!empty($key)) {
                putenv("{$key}={$value}");
                $_ENV[$key]    = $value;
                $_SERVER[$key] = $value;
            }
        }
    }

    // =====================================================
    // VALIDAÇÃO DE DATA
    // =====================================================

    /**
     * Valida e retorna data no formato Y-m-d ou lança exceção
     */
    public static function validateDate(string $input, string $field = 'Data'): string {
        $date = DateTime::createFromFormat('Y-m-d', trim($input));
        if (!$date || $date->format('Y-m-d') !== trim($input)) {
            throw new InvalidArgumentException("{$field} inválida. Use o formato AAAA-MM-DD.");
        }
        return $date->format('Y-m-d');
    }
}
