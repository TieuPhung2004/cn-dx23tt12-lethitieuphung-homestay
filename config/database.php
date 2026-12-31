<?php
/**
 * Kết nối PDO MySQL + Tự động khởi tạo Database & Dữ liệu mẫu (Zero-Config Auto-Setup)
 * Lần đầu chạy web: tự tạo database `homestay_tv_db`, tạo bảng và nạp dữ liệu mẫu từ setup/homestay_db.sql.
 */

require_once __DIR__ . '/config.php';

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        $check = $pdo->query("SHOW TABLES LIKE 'rooms'")->fetch();
        if (!$check) {
            runAutoSetup($pdo);
        } else {
            ensureDemoPasswordsHashed($pdo);
        }
        return $pdo;
    } catch (PDOException $e) {
        if ((int) $e->getCode() === 1049 || stripos($e->getMessage(), 'Unknown database') !== false) {
            try {
                $serverDsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';
                $serverPdo = new PDO($serverDsn, DB_USER, DB_PASS, $options);
                $serverPdo->exec(
                    'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
                );
                $serverPdo->exec('USE `' . DB_NAME . '`');
                runAutoSetup($serverPdo);
                $pdo = $serverPdo;
                return $pdo;
            } catch (PDOException $ex) {
                renderDbErrorPage($ex->getMessage());
            }
        }
        renderDbErrorPage($e->getMessage());
    }

    return $pdo;
}

function splitSqlStatements(string $sql): array
{
    $sql = str_replace(["\r\n", "\r"], "\n", $sql);
    $lines = explode("\n", $sql);
    $filtered = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '--') === 0) {
            continue;
        }
        $filtered[] = $line;
    }

    $cleanSql = implode("\n", $filtered);
    $statements = [];
    $buffer = '';
    $inSingleQuote = false;
    $length = strlen($cleanSql);

    for ($i = 0; $i < $length; $i++) {
        $char = $cleanSql[$i];
        $prev = $i > 0 ? $cleanSql[$i - 1] : '';

        if ($char === "'" && $prev !== '\\') {
            if ($inSingleQuote && $i + 1 < $length && $cleanSql[$i + 1] === "'") {
                $buffer .= "''";
                $i++;
                continue;
            }
            $inSingleQuote = !$inSingleQuote;
        }

        if ($char === ';' && !$inSingleQuote) {
            $stmt = trim($buffer);
            if (
                $stmt !== '' &&
                stripos($stmt, 'CREATE DATABASE') !== 0 &&
                stripos($stmt, 'USE ') !== 0
            ) {
                $statements[] = $stmt;
            }
            $buffer = '';
        } else {
            $buffer .= $char;
        }
    }

    $remaining = trim($buffer);
    if (
        $remaining !== '' &&
        stripos($remaining, 'CREATE DATABASE') !== 0 &&
        stripos($remaining, 'USE ') !== 0
    ) {
        $statements[] = $remaining;
    }

    return $statements;
}

function ensureDemoPasswordsHashed(PDO $pdo): void
{
    try {
        $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
        $staffHash = password_hash('123456', PASSWORD_DEFAULT);

        $stmtAdmin = $pdo->prepare("UPDATE users SET password_hash = ? WHERE password_hash = 'DEMO_HASH_ADMIN123'");
        $stmtAdmin->execute([$adminHash]);

        $stmtStaff = $pdo->prepare("UPDATE users SET password_hash = ? WHERE password_hash = 'DEMO_HASH_123456'");
        $stmtStaff->execute([$staffHash]);
    } catch (PDOException $e) {
        // Bỏ qua nếu bảng users chưa tồn tại
    }
}

function runAutoSetup(PDO $pdo): void
{
    $sqlFile = dirname(__DIR__) . '/setup/homestay_db.sql';
    if (!file_exists($sqlFile)) {
        renderDbErrorPage('Không tìm thấy file khởi tạo CSDL: setup/homestay_db.sql');
    }

    $sql = file_get_contents($sqlFile);
    if ($sql === false) {
        renderDbErrorPage('Không thể đọc file setup/homestay_db.sql');
    }

    $statements = splitSqlStatements($sql);
    foreach ($statements as $stmt) {
        $pdo->exec($stmt);
    }

    ensureDemoPasswordsHashed($pdo);
}

function renderDbErrorPage(string $detail): void
{
    http_response_code(503);
    $safeDetail = htmlspecialchars($detail, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hướng dẫn kết nối MySQL - Homestay TV</title>
<style>
  body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f4f8f6; color: #1f2937; margin: 0; padding: 40px 16px; }
  .card { max-width: 640px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 32px; box-shadow: 0 12px 32px rgba(15,118,110,.12); border: 1px solid #cce7e2; }
  h1 { color: #0f766e; margin-top: 0; font-size: 22px; }
  .step { background: #f8faf9; border-left: 4px solid #0f766e; padding: 12px 16px; border-radius: 8px; margin: 12px 0; }
  .err { background: #fef2f2; color: #991b1b; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-top: 16px; word-break: break-word; }
  .btn { display: inline-block; margin-top: 18px; background: #0f766e; color: #fff; text-decoration: none; padding: 10px 22px; border-radius: 8px; font-weight: 600; }
</style>
</head>
<body>
  <div class="card">
    <h1>Chưa kết nối được MySQL (XAMPP)</h1>
    <p>Hệ thống <strong>Homestay TV</strong> sẽ <strong>tự động tạo CSDL <code>homestay_tv_db</code> và nạp dữ liệu mẫu</strong> ngay khi MySQL hoạt động.</p>
    <div class="step"><strong>Bước 1:</strong> Mở ứng dụng <strong>XAMPP Control Panel</strong> (hoặc chạy file <code>CHAY_WEB.bat</code>).</div>
    <div class="step"><strong>Bước 2:</strong> Bấm <strong>Start</strong> cho cả <strong>Apache</strong> và <strong>MySQL</strong> (chuyển sang màu xanh lá).</div>
    <div class="step"><strong>Bước 3:</strong> Nhấn nút tải lại trang bên dưới.</div>
    <a class="btn" href="">Tải lại trang</a>
    <div class="err"><strong>Chi tiết kỹ thuật:</strong> {$safeDetail}</div>
  </div>
</body>
</html>
HTML;
    exit;
}
