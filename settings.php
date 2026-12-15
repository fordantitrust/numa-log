<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
requireAuth();
// Admin only (anyone in single-user mode, AUTH_ENABLED = false).
if (!canManageSettings()) {
    header('Location: index.php');
    exit;
}
$canAccessBackup = AUTH_ENABLED && (currentUser()['role'] ?? '') === 'admin';
$backupTab = ($_GET['tab'] ?? '') === 'backup';
if ($backupTab && !$canAccessBackup) {
    header('Location: settings.php');
    exit;
}
$idoltrackOn = !$backupTab && idoltrackEnabled();
?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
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
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
    <?php if ($backupTab): ?>
    <script src="assets/responsive-ui.js?v=<?= APP_VERSION ?>.layout2" defer></script>
    <?php endif; ?>
</head>
<body class="nl-redesign nl-settings">
<script>
window.fetch = (function(origFetch) { return function(url, opts = {}) { if (opts.body instanceof FormData) { const t = document.querySelector('meta[name="csrf-token"]')?.content; if (t && !opts.body.has('csrf_token')) opts.body.append('csrf_token', t); } if (!opts.cache) opts.cache = 'no-store'; return origFetch.call(this, url, opts); }; })(window.fetch);
</script>

<?php $navActive = 'settings'; $navIcon = 'bi-gear'; $navTitle = t('settings.title'); require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid nl-main nl-workspace py-3 py-lg-4">
    <h1 class="nl-heading mb-3"><?= t('settings.title') ?></h1>
    <?php if ($canAccessBackup): ?>
    <nav class="nav nav-pills mb-3 gap-1" aria-label="<?= t('settings.title') ?>">
        <a href="settings.php" class="nav-link<?= !$backupTab ? ' active' : '' ?>" <?= !$backupTab ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-gear" aria-hidden="true"></i> <?= t('nav.settings') ?>
        </a>
        <a href="settings.php?tab=backup" class="nav-link<?= $backupTab ? ' active' : '' ?>" <?= $backupTab ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-database" aria-hidden="true"></i> <?= t('backup.title') ?>
        </a>
    </nav>
    <?php endif; ?>
    <?php if ($backupTab): ?>
    <details class="nl-top-panel" open>
        <summary><?= t('backup.info') ?> · <?= t('backup.upload_title') ?></summary>
        <div class="nl-top-panel-grid">
            <div class="card mb-3">
                <div class="card-header py-2"><strong><?= t('backup.info') ?></strong></div>
                <div class="card-body py-2 small">
                    <div class="mb-2"><i class="bi bi-info-circle text-primary"></i> <?= t('backup.info1') ?></div>
                    <div class="mb-2"><i class="bi bi-shield-check text-success"></i> <?= t('backup.info2') ?></div>
                    <div><i class="bi bi-exclamation-triangle text-warning"></i> <?= t('backup.info3') ?></div>
                </div>
            </div>
            <div class="card">
                <div class="card-header py-2"><strong><?= t('backup.upload_title') ?></strong></div>
                <div class="card-body py-2">
                    <form id="uploadForm">
                        <div class="mb-2">
                            <input type="file" class="form-control form-control-sm" id="uploadFile" accept=".sqlite">
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="uploadBackup()">
                            <i class="bi bi-upload"></i> <?= t('backup.upload') ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </details>

    <div class="card">
        <div class="card-header py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <strong><i class="bi bi-clock-history"></i> <?= t('backup.snapshots') ?></strong>
            <button class="btn btn-primary btn-sm" onclick="showCreateModal()">
                <i class="bi bi-plus-lg"></i> <?= t('backup.create') ?>
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 nl-card-table">
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th><?= t('backup.filename') ?></th>
                        <th class="text-end" style="width:100px"><?= t('backup.size') ?></th>
                        <th style="width:172px"><?= t('backup.created') ?></th>
                        <th style="width:172px"></th>
                    </tr>
                </thead>
                <tbody id="backupList">
                    <tr><td colspan="5" class="text-center text-muted py-4"><?= t('common.loading') ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="row g-3">
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="card">
                <div class="card-header py-2"><strong><i class="bi bi-plug"></i> <?= t('settings.integrations') ?></strong></div>
                <div class="card-body py-0">
                    <div class="setting-row nl-setting-row">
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
    <?php endif; ?>
</main>

<?php if ($backupTab): ?>
<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= t('backup.create') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small"><?= t('backup.label') ?></label>
                    <input type="text" class="form-control form-control-sm" id="backupLabel" placeholder="<?= t('backup.label_ph') ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
                <button type="button" class="btn btn-primary btn-sm" onclick="createBackup()">
                    <i class="bi bi-database-add"></i> <?= t('backup.create_btn') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Restore Confirm Modal -->
<div class="modal fade" id="restoreModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-warning"><i class="bi bi-exclamation-triangle"></i> <?= t('backup.confirm_restore') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><?= t('backup.restore_from') ?> <strong id="restoreName"></strong>?</p>
                <p class="small text-muted mb-0"><?= t('backup.restore_warn') ?></p>
                <input type="hidden" id="restoreFile">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
                <button type="button" class="btn nl-row-action btn-warning btn-sm" onclick="confirmRestore()">
                    <i class="bi bi-arrow-counterclockwise"></i> <?= t('backup.restore') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= t('backup.confirm_delete') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><?= t('backup.delete_q') ?> <strong id="deleteName"></strong>?</p>
                <input type="hidden" id="deleteFile">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
                <button type="button" class="btn nl-row-action btn-danger btn-sm" onclick="confirmDelete()">
                    <i class="bi bi-trash"></i> <?= t('common.delete') ?>
                </button>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast align-items-center border-0" id="saveToast" role="status" aria-live="polite">
        <div class="d-flex"><div class="toast-body" id="saveToastBody"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="<?= t('common.close') ?>"></button></div>
    </div>
</div>

<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.I18N=<?= json_encode(loadLang(), JSON_UNESCAPED_UNICODE) ?>;window.LANG='<?= currentLang() ?>';</script>
<script src="assets/i18n.js?v=<?= APP_VERSION ?>"></script>
<?php if ($backupTab): ?>
<script src="assets/settings-backup.js?v=<?= APP_VERSION ?>"></script>
<?php else: ?>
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
<?php endif; ?>
</body>
</html>
