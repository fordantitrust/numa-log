<?php

declare(strict_types=1);

require __DIR__ . '/config.php';

startAppSession();

// Handle logout
if (($_GET['action'] ?? '') === 'logout') {
    session_destroy();
    header('Location: login.php');
    exit;
}

// If already logged in, redirect
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

// Check if admin still uses the default password
$showDefaultHint = false;
try {
    $adminRow = getDB()->query("SELECT password FROM users WHERE username = 'admin' LIMIT 1")->fetch();
    if ($adminRow && password_verify('admin', $adminRow['password'])) {
        $showDefaultHint = true;
    }
} catch (\Exception $e) {}

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = t('login.err_empty');
    } else {
        $pdo = getDB();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        // Brute-force protection: max 5 failed attempts per IP per 15 minutes
        $stmtCheck = $pdo->prepare(
            "SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND attempted_at >= datetime('now', '-15 minutes', 'localtime')"
        );
        $stmtCheck->execute([':ip' => $ip]);
        if ((int) $stmtCheck->fetchColumn() >= 5) {
            $error = t('login.err_throttle');
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
            $stmt->execute([':u' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['display_name'] = $user['display_name'];
                $_SESSION['role'] = $user['role'];

                // Update last login
                $pdo->prepare("UPDATE users SET last_login = datetime('now','localtime') WHERE id = :id")
                    ->execute([':id' => $user['id']]);

                // Clean up old login attempts for this IP on successful login
                $pdo->prepare("DELETE FROM login_attempts WHERE ip = :ip")
                    ->execute([':ip' => $ip]);

                // Force password change if still using the default 'admin' password
                if (password_verify('admin', $user['password'])) {
                    $_SESSION['force_password_change'] = true;
                    header('Location: change_password_required.php');
                    exit;
                }

                header('Location: index.php');
                exit;
            } else {
                // Record failed attempt
                $pdo->prepare("INSERT INTO login_attempts (ip) VALUES (:ip)")
                    ->execute([':ip' => $ip]);

                // Purge attempts older than 1 hour to keep the table small
                $pdo->exec("DELETE FROM login_attempts WHERE attempted_at < datetime('now', '-1 hour', 'localtime')");

                $error = t('login.err_invalid');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= t('login.title') ?> - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
</head>
<body class="nl-redesign nl-auth">
    <main class="card nl-auth-card">
        <header class="nl-auth-header">
            <span class="nl-auth-icon"><i class="bi bi-stars" aria-hidden="true"></i></span>
            <p class="nl-auth-brand">Numa Log</p>
            <h1 class="nl-heading mb-0"><?= t('login.title') ?></h1>
        </header>
        <div class="card-body p-4">
            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <div class="mb-3">
                    <label class="form-label" for="auth-username"><?= t('login.username') ?></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="auth-username" name="username" autocomplete="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="auth-password"><?= t('login.password') ?></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="auth-password" name="password" autocomplete="current-password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right"></i> <?= t('login.submit') ?>
                </button>
            </form>
            <?php if ($showDefaultHint): ?>
            <div class="text-center mt-3 small text-muted">
                <?= t('login.default_hint') ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="card-footer text-center small text-muted py-2 d-flex justify-content-between align-items-center">
            <span>v<?= APP_VERSION ?></span>
            <span class="btn-group" role="group" aria-label="Language">
                <a href="<?= htmlspecialchars(langUrl('en')) ?>" class="btn btn-outline-secondary btn-sm py-0 px-2<?= currentLang() === 'en' ? ' active' : '' ?>">EN</a>
                <a href="<?= htmlspecialchars(langUrl('th')) ?>" class="btn btn-outline-secondary btn-sm py-0 px-2<?= currentLang() === 'th' ? ' active' : '' ?>">TH</a>
            </span>
        </div>
    </main>
</body>
</html>
