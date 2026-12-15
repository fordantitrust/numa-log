<?php

declare(strict_types=1);

require __DIR__ . '/config.php';

requireAuth();

$error = '';
$me = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($newPassword === '') {
        $error = t('pwchange.err_empty');
    } elseif (strlen($newPassword) < 12) {
        $error = t('pwchange.err_short');
    } elseif ($newPassword !== $confirmPassword) {
        $error = t('pwchange.err_mismatch');
    } else {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        getDB()->prepare("UPDATE users SET password = :pw WHERE id = :id")
            ->execute([':pw' => $hash, ':id' => $me['id']]);

        unset($_SESSION['force_password_change']);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= t('pwchange.title') ?> - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
</head>
<body class="nl-redesign nl-auth">
    <main class="card nl-auth-card">
        <header class="nl-auth-header">
            <span class="nl-auth-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
            <p class="nl-auth-brand">Numa Log</p>
            <h1 class="nl-heading mb-0"><?= t('pwchange.title') ?></h1>
        </header>
        <div class="card-body p-4">
            <div class="alert alert-warning py-2 small mb-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                <?= t('pwchange.warning') ?>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <div class="mb-3">
                    <label class="form-label" for="auth-new_password"><?= t('pwchange.new') ?> <span class="text-muted">(<?= t('pwchange.hint') ?>)</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="auth-new_password" name="new_password" autocomplete="new-password" required autofocus minlength="12">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="auth-confirm_password"><?= t('pwchange.confirm') ?></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="auth-confirm_password" name="confirm_password" autocomplete="new-password" required minlength="12">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-circle"></i> <?= t('pwchange.submit') ?>
                </button>
            </form>
        </div>
        <div class="card-footer text-center py-2 d-flex justify-content-between align-items-center">
            <a href="login.php?action=logout" class="small text-muted">
                <i class="bi bi-box-arrow-left"></i> <?= t('pwchange.logout') ?>
            </a>
            <span class="btn-group" role="group" aria-label="Language">
                <a href="<?= htmlspecialchars(langUrl('en')) ?>" class="btn btn-outline-secondary btn-sm py-0 px-2<?= currentLang() === 'en' ? ' active' : '' ?>">EN</a>
                <a href="<?= htmlspecialchars(langUrl('th')) ?>" class="btn btn-outline-secondary btn-sm py-0 px-2<?= currentLang() === 'th' ? ' active' : '' ?>">TH</a>
            </span>
        </div>
    </main>
</body>
</html>
