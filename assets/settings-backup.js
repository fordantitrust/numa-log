const $ = id => document.getElementById(id);

document.addEventListener('DOMContentLoaded', loadBackups);

async function loadBackups() {
    const res = await fetch('api.php?action=backup_list').then(r => r.json());
    const backups = res.backups;

    if (backups.length === 0) {
        $('backupList').innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">${t('backup.none')}</td></tr>`;
        return;
    }

    $('backupList').innerHTML = backups.map((b, i) => `
        <tr>
            <td class="text-muted">${i + 1}</td>
            <td><i class="bi bi-file-earmark-zip text-primary"></i> <strong>${esc(b.filename)}</strong></td>
            <td class="text-end">${formatSize(b.size)}</td>
            <td>${b.created}</td>
            <td class="text-end">
                <a href="api.php?action=backup_download&filename=${encodeURIComponent(b.filename)}" class="btn nl-row-action btn-outline-primary btn-sm" title="${t('backup.download')}"><i class="bi bi-download"></i></a>
                <button class="btn nl-row-action btn-outline-warning btn-sm" onclick="showRestore('${escJs(b.filename)}')" title="${t('backup.restore')}"><i class="bi bi-arrow-counterclockwise"></i></button>
                <button class="btn nl-row-action btn-outline-danger btn-sm" onclick="showDelete('${escJs(b.filename)}')" title="${t('common.delete')}"><i class="bi bi-trash"></i></button>
            </td>
        </tr>
    `).join('');
}

function showCreateModal() {
    $('backupLabel').value = '';
    new bootstrap.Modal($('createModal')).show();
}

async function createBackup() {
    const body = new FormData();
    body.append('action', 'backup_create');
    body.append('label', $('backupLabel').value);
    const res = await fetch('api.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    bootstrap.Modal.getInstance($('createModal')).hide();
    alert(t('backup.created_alert', { name: res.filename }));
    loadBackups();
}

function showRestore(filename) {
    $('restoreFile').value = filename;
    $('restoreName').textContent = filename;
    new bootstrap.Modal($('restoreModal')).show();
}

async function confirmRestore() {
    const body = new FormData();
    body.append('action', 'backup_restore');
    body.append('filename', $('restoreFile').value);
    const res = await fetch('api.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    bootstrap.Modal.getInstance($('restoreModal')).hide();
    alert(res.message);
    loadBackups();
}

function showDelete(filename) {
    $('deleteFile').value = filename;
    $('deleteName').textContent = filename;
    new bootstrap.Modal($('deleteModal')).show();
}

async function confirmDelete() {
    const body = new FormData();
    body.append('action', 'backup_delete');
    body.append('filename', $('deleteFile').value);
    await fetch('api.php', { method: 'POST', body });
    bootstrap.Modal.getInstance($('deleteModal')).hide();
    loadBackups();
}

async function uploadBackup() {
    const file = $('uploadFile').files[0];
    if (!file) { alert(t('backup.select_file')); return; }
    if (!file.name.endsWith('.sqlite')) { alert(t('backup.only_sqlite')); return; }

    const body = new FormData();
    body.append('action', 'backup_upload');
    body.append('file', file);
    const res = await fetch('backup_upload.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    alert(t('backup.uploaded_alert', { name: res.filename }));
    $('uploadFile').value = '';
    loadBackups();
}

function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / 1048576).toFixed(1) + ' MB';
}

function esc(s) { const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }
function escJs(s) { return (s || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'"); }
