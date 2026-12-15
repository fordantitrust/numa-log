<?php
require __DIR__ . '/config.php';
requireAuth();
$me = currentUser();
?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= t('users.title') ?> - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #7c3aed; --primary-hover: #6d28d9; }
        body { background: #f3f4f6; font-size: 14px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .table th { font-size: 12px; text-transform: uppercase; color: #6b7280; }
        .badge-admin { background: #dc2626; color: white; }
        .badge-user { background: #16a34a; color: white; }
        /* --- Mobile --- */
        .card-body.p-0 { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        @media (max-width: 575.98px) {
            input[type="text"], input[type="date"], input[type="password"],
            select, textarea { font-size: 16px !important; }
            .container-fluid { padding-left: .75rem; padding-right: .75rem; }
        }
    </style>
    <meta name="csrf-token" content="<?= htmlspecialchars(csrfToken()) ?>">
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
    <script src="assets/responsive-ui.js?v=<?= APP_VERSION ?>.layout2" defer></script>
</head>
<body class="nl-redesign nl-users">
<script>
window.fetch = (function(origFetch) { return function(url, opts = {}) { if (opts.body instanceof FormData) { const t = document.querySelector('meta[name="csrf-token"]')?.content; if (t && !opts.body.has('csrf_token')) opts.body.append('csrf_token', t); } if (!opts.cache) opts.cache = 'no-store'; return origFetch.call(this, url, opts); }; })(window.fetch);
</script>

<?php $navActive = 'users'; $navIcon = 'bi-people-fill'; $navTitle = t('users.title'); require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid nl-main nl-workspace py-3 py-lg-4">
    <h1 class="nl-heading mb-3"><?= t('users.title') ?></h1>
    <details class="nl-top-panel" open>
        <summary><?= t('users.current_user') ?> · <?= t('users.change_my_pw') ?></summary>
        <div class="nl-top-panel-grid">
            <div class="card mb-3">
                <div class="card-header py-2"><strong><?= t('users.current_user') ?></strong></div>
                <div class="card-body py-2">
                    <div><strong><?= htmlspecialchars($me['display_name']) ?></strong></div>
                    <div class="small text-muted"><?= htmlspecialchars($me['username']) ?></div>
                    <div class="mt-1"><span class="badge badge-<?= $me['role'] ?>"><?= $me['role'] ?></span></div>
                </div>
            </div>
            <div class="card">
                <div class="card-header py-2"><strong><?= t('users.change_my_pw') ?></strong></div>
                <div class="card-body py-2">
                    <form id="pwForm">
                        <div class="mb-2">
                            <label class="form-label small" for="pwCurrent"><?= t('users.pw_current') ?></label>
                            <input type="password" class="form-control" id="pwCurrent" autocomplete="current-password" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small" for="pwNew"><?= t('users.pw_new') ?></label>
                            <input type="password" class="form-control" id="pwNew" autocomplete="new-password" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small" for="pwConfirm"><?= t('users.pw_confirm') ?></label>
                            <input type="password" class="form-control" id="pwConfirm" autocomplete="new-password" required>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm w-100" onclick="changeMyPassword()">
                            <i class="bi bi-key"></i> <?= t('users.change_pw') ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </details>

    <div class="card">
        <div class="card-header py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <strong><i class="bi bi-people-fill"></i> <?= t('nav.users') ?></strong>
            <?php if ($me['role'] === 'admin'): ?>
            <button class="btn btn-primary btn-sm" onclick="showForm()">
                <i class="bi bi-plus-lg"></i> <?= t('users.add') ?>
            </button>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0 nl-card-table">
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th><?= t('users.username') ?></th>
                        <th><?= t('users.display_name') ?></th>
                        <th><?= t('users.role') ?></th>
                        <th><?= t('users.last_login') ?></th>
                        <th style="width:124px"></th>
                    </tr>
                </thead>
                <tbody id="userList">
                    <tr><td colspan="6" class="text-center text-muted py-4"><?= t('common.loading') ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- User Form Modal -->
<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formTitle"><?= t('users.add') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <input type="hidden" id="uId">
                    <div class="mb-2">
                        <label class="form-label small"><?= t('users.username') ?></label>
                        <input type="text" class="form-control form-control-sm" id="uUsername" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small"><?= t('users.display_name') ?></label>
                        <input type="text" class="form-control form-control-sm" id="uDisplayName" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small"><?= t('users.password') ?> <span class="text-muted" id="pwHint"><?= t('users.pw_required') ?></span></label>
                        <input type="password" class="form-control form-control-sm" id="uPassword">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small"><?= t('users.role') ?></label>
                        <select class="form-select form-select-sm" id="uRole">
                            <option value="user"><?= t('users.role_user') ?></option>
                            <option value="admin"><?= t('users.role_admin') ?></option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
                <button type="button" class="btn btn-primary btn-sm" onclick="saveUser()">
                    <i class="bi bi-check-lg"></i> <?= t('common.save') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= t('users.confirm_delete') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><?= t('users.delete_q') ?> <strong id="delName"></strong>?</p>
                <input type="hidden" id="delId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
                <button type="button" class="btn nl-row-action btn-danger btn-sm" onclick="confirmDelete()"><i class="bi bi-trash"></i> <?= t('common.delete') ?></button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.I18N=<?= json_encode(loadLang(), JSON_UNESCAPED_UNICODE) ?>;window.LANG='<?= currentLang() ?>';</script>
<script src="assets/i18n.js?v=<?= APP_VERSION ?>"></script>
<script>
const $ = id => document.getElementById(id);
const ME = <?= json_encode($me) ?>;
let allUsers = [];

document.addEventListener('DOMContentLoaded', loadUsers);

async function loadUsers() {
    const res = await fetch('api_users.php?action=list').then(r => r.json());
    allUsers = res.users;
    renderTable();
}

function renderTable() {
    if (allUsers.length === 0) {
        $('userList').innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">${t('users.none')}</td></tr>`;
        return;
    }
    $('userList').innerHTML = allUsers.map((u, i) => {
        const isMe = u.id == ME.id;
        const badge = u.role === 'admin' ? '<span class="badge badge-admin">admin</span>' : '<span class="badge badge-user">user</span>';
        const btns = ME.role === 'admin' ? `
            <button class="btn nl-row-action btn-outline-primary btn-sm" onclick="editUser(${u.id})" title="${t('common.edit')}"><i class="bi bi-pencil"></i></button>
            ${!isMe ? `<button class="btn nl-row-action btn-outline-danger btn-sm" onclick="deleteUser(${u.id}, '${escJs(u.username)}')" title="${t('common.delete')}"><i class="bi bi-trash"></i></button>` : ''}
        ` : '';
        return `<tr${isMe ? ' class="table-active"' : ''}>
            <td class="text-muted">${i + 1}</td>
            <td><strong>${esc(u.username)}</strong>${isMe ? ` <span class="badge bg-secondary">${t('users.you')}</span>` : ''}</td>
            <td>${esc(u.display_name)}</td>
            <td>${badge}</td>
            <td class="small text-muted">${u.last_login || '-'}</td>
            <td>${btns}</td>
        </tr>`;
    }).join('');
}

function showForm() {
    $('uId').value = '';
    $('userForm').reset();
    $('uRole').value = 'user';
    $('formTitle').textContent = t('users.add');
    $('uUsername').readOnly = false;
    $('uPassword').required = true;
    $('pwHint').textContent = t('users.pw_required');
    new bootstrap.Modal($('formModal')).show();
}

function editUser(id) {
    const u = allUsers.find(x => x.id == id);
    if (!u) return;
    $('uId').value = u.id;
    $('uUsername').value = u.username;
    $('uUsername').readOnly = true;
    $('uDisplayName').value = u.display_name;
    $('uPassword').value = '';
    $('uPassword').required = false;
    $('pwHint').textContent = t('users.pw_keep');
    $('uRole').value = u.role;
    $('formTitle').textContent = t('users.edit_prefix', { name: u.username });
    new bootstrap.Modal($('formModal')).show();
}

async function saveUser() {
    const form = $('userForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }

    const id = $('uId').value;
    if (!id && !$('uPassword').value) {
        alert(t('users.pw_req_new'));
        return;
    }

    const body = new FormData();
    body.append('action', 'save');
    if (id) body.append('id', id);
    body.append('username', $('uUsername').value);
    body.append('display_name', $('uDisplayName').value);
    if ($('uPassword').value) body.append('password', $('uPassword').value);
    body.append('role', $('uRole').value);

    const res = await fetch('api_users.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    bootstrap.Modal.getInstance($('formModal')).hide();
    loadUsers();
}

function deleteUser(id, name) {
    $('delId').value = id;
    $('delName').textContent = name;
    new bootstrap.Modal($('deleteModal')).show();
}

async function confirmDelete() {
    const body = new FormData();
    body.append('action', 'delete');
    body.append('id', $('delId').value);
    const res = await fetch('api_users.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    bootstrap.Modal.getInstance($('deleteModal')).hide();
    loadUsers();
}

async function changeMyPassword() {
    const current = $('pwCurrent').value;
    const pw = $('pwNew').value;
    const confirm = $('pwConfirm').value;
    if (!current || !pw || !confirm) { alert(t('users.fill_all')); return; }
    if (pw !== confirm) { alert(t('users.pw_mismatch')); return; }
    if (pw.length < 4) { alert(t('users.pw_min')); return; }

    const body = new FormData();
    body.append('action', 'change_password');
    body.append('current_password', current);
    body.append('new_password', pw);

    const res = await fetch('api_users.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    alert(t('users.pw_changed'));
    $('pwForm').reset();
}

function esc(s) { const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }
function escJs(s) { return (s || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'"); }
</script>
</body>
</html>
