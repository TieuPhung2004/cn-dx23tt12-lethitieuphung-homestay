<?php
/**
 * Xác thực & quản lý phiên đăng nhập quản trị viên (Admin / Lễ tân).
 */

function current_admin(): ?array
{
    return $_SESSION['admin_user'] ?? null;
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user']['id']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('warning', 'Vui lòng đăng nhập tài khoản quản trị để truy cập khu vực này.');
        redirect_to(url_page('admin_login'));
    }
}

function attempt_admin_login(PDO $pdo, string $identifier, string $password): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, username, email, full_name, password_hash, role
         FROM users
         WHERE username = :u OR email = :e
         LIMIT 1'
    );
    $stmt->execute([
        ':u' => trim($identifier),
        ':e' => trim($identifier),
    ]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_user'] = [
            'id'        => (int) $user['id'],
            'username'  => $user['username'],
            'email'     => $user['email'],
            'full_name' => $user['full_name'],
            'role'      => $user['role'],
        ];
        return $_SESSION['admin_user'];
    }

    return null;
}

function logout_admin(): void
{
    unset($_SESSION['admin_user']);
    session_regenerate_id(true);
}
