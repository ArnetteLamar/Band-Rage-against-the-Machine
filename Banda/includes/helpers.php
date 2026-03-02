<?php
// /Banda/includes/helpers.php
// /Banda/includes/helpers.php

if (!function_exists('user_products')) {
    /**
     * Lista produtos criados pelo utilizador.
     * @return array<int,array{id:int,name:string,price:float|null,image_path:?string,created_at:?string}>
     */
   function user_products(PDO $pdo, int $user_id, int $limit = 50): array {
    $limit = max(1, (int)$limit); // segurança
    $sql = "
        SELECT p.id, p.name, p.price, p.image_path, p.created_at
        FROM products p
        WHERE p.user_id = ?
        ORDER BY p.created_at DESC, p.id DESC
        LIMIT $limit
    ";
    $st = $pdo->prepare($sql);
    $st->execute([$user_id]);
    return $st->fetchAll() ?: [];
}
}

// Sessão
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/** Escape HTML seguro */
if (!function_exists('h')) {
    function h($v): string {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }
}

/** URL base do projeto (ex.: /Banda) */
if (!function_exists('base_url')) {
    function base_url(): string {
        $docRoot    = rtrim(str_replace('\\','/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
        $projRootFs = rtrim(str_replace('\\','/', realpath(__DIR__ . '/..')), '/');
        $base       = str_replace($docRoot, '', $projRootFs);
        return $base ?: '';
    }
}

/** Redirecionar relativo à base */
if (!function_exists('go')) {
    function go(string $path): void {
        header('Location: ' . rtrim(base_url(), '/') . '/' . ltrim($path, '/'));
        exit;
    }
}

/** Está logado? */
if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool {
        return !empty($_SESSION['user_id']);
    }
}

/** Exigir login */
if (!function_exists('require_login')) {
    function require_login(): void {
        if (!is_logged_in()) {
            // mantém a página de destino para depois do login
            $redirect = $_SERVER['REQUEST_URI'] ?? (base_url() . '/index.php');
            header('Location: ' . rtrim(base_url(), '/') . '/auth/login.php?redirect=' . urlencode($redirect));
            exit;
        }
    }
}

/** Utilizador atual */
if (!function_exists('current_user')) {
    function current_user(PDO $pdo): ?array {
        if (empty($_SESSION['user_id'])) return null;

        $stmt = $pdo->prepare('
            SELECT id, username, email, role, profile_pic
            FROM users
            WHERE id = ?
            LIMIT 1
        ');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
}
