<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
requireAuth();
// Admin only (anyone in single-user mode, AUTH_ENABLED = false).
if (!canManageSettings()) {
    header('Location: index.php');
    exit;
}
$idoltrackOn = idoltrackEnabled();
?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('settings.title') ?> - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #7c3aed; --primary-hover: #6d28d9; }
        body { background: #f3f4f6; font-size: 14px; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .form-switch .form-check-input { width: 2.5em; height: 1.25em; cursor: pointer; }
        .form-switch .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
        .setting-row + .setting-row { border-top: 1px solid #e5e7eb; }
        @media (max-width: 575.98px) {
            .container-fluid { padding-left: .75rem; padding-right: .75rem; }
        }
    </style>
    <meta name="csrf-token" content="<?= htmlspecialchars(csrfToken()) ?>">
</head>
<body>
<script>
window.fetch = (function(origFetch) { return function(url, opts = {}) { if (opts.body instanceof FormData) { const t = document.querySelector('meta[name="csrf-token"]')?.content; if (t && !opts.body.has('csrf_token')) opts.body.append('csrf_token', t); } if (!opts.cache) opts.cache = 'no-store'; return origFetch.call(this, url, opts); }; })(window.fetch);
</script>

<?php $navActive = 'settings'; $navIcon = 'bi-gear'; $navTitle = t('settings.title'); require __DIR__ . '/navbar.php'; ?>

<div class="container-fluid py-3">
    <div class="row g-3">
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="card">
                <div class="card-header py-2"><strong><i class="bi bi-plug"></i> <?= t('settings.integrations') ?></strong></div>
                <div class="card-body py-0">
                    <div class="setting-row d-flex justify-content-between align-items-start gap-3 py-3">
                        <div>
                            <label class="fw-semibold" for="sIdoltrack"><i class="bi bi-cloud-download"></i> <?= t('settings.idoltrack_enabled') ?></label>
                            <div class="small text-muted"><?= t('settings.idoltrack_hint') ?></div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="sIdoltrack"
                                   data-key="idoltrack_enabled" <?= $idoltrackOn ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>
            <div class="small text-muted mt-2"><i class="bi bi-info-circle"></i> <?= t('settings.applies_to_all') ?></div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast align-items-center border-0" id="saveToast" role="status" aria-live="polite">
        <div class="d-flex"><div class="toast-body" id="saveToastBody"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.I18N=<?= json_encode(loadLang(), JSON_UNESCAPED_UNICODE) ?>;window.LANG='<?= currentLang() ?>';</script>
<script src="assets/i18n.js?v=<?= APP_VERSION ?>"></script>
<script>
function toast(msg, ok) {
    const el = document.getElementById('saveToast');
    el.classList.toggle('text-bg-success', ok);
    el.classList.toggle('text-bg-danger', !ok);
    document.getElementById('saveToastBody').textContent = msg;
    bootstrap.Toast.getOrCreateInstance(el, { delay: 2000 }).show();
}

// Each switch saves on change; on failure it flips back so the UI never lies.
document.querySelectorAll('input[role="switch"][data-key]').forEach(sw => {
    sw.addEventListener('change', async () => {
        const body = new FormData();
        body.append('action', 'setting_save');
        body.append('key', sw.dataset.key);
        body.append('value', sw.checked ? '1' : '0');
        sw.disabled = true;
        try {
            const res = await fetch('api.php', { method: 'POST', body }).then(r => r.json());
            if (res.error) throw new Error(res.error);
            toast(t('settings.saved'), true);
        } catch (e) {
            sw.checked = !sw.checked;
            toast(e.message || t('settings.save_failed'), false);
        } finally {
            sw.disabled = false;
        }
    });
});
</script>
</body>
</html>
