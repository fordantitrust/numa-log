<?php require __DIR__ . '/config.php'; requireAuth(); $idoltrackOn = idoltrackEnabled(); ?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= t('events.title') ?> - Numa Log</title>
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
        .stat-muted { color: #9ca3af; font-size: 12px; }
        .table th { font-size: 12px; text-transform: uppercase; color: #6b7280; }
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        @media (max-width: 575.98px) {
            input[type="text"], input[type="date"], select, textarea { font-size: 16px !important; }
            .container-fluid { padding-left: .75rem; padding-right: .75rem; }
        }
    </style>
    <meta name="csrf-token" content="<?= htmlspecialchars(csrfToken()) ?>">
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
    <script src="assets/responsive-ui.js?v=<?= APP_VERSION ?>.layout2" defer></script>
</head>
<body class="nl-redesign nl-events">
<script>
window.fetch = (function(origFetch) { return function(url, opts = {}) { if (opts.body instanceof FormData) { const t = document.querySelector('meta[name="csrf-token"]')?.content; if (t && !opts.body.has('csrf_token')) opts.body.append('csrf_token', t); } if (!opts.cache) opts.cache = 'no-store'; return origFetch.call(this, url, opts); }; })(window.fetch);
</script>

<?php $navActive = 'events'; $navIcon = 'bi-calendar-event'; $navTitle = t('events.title'); require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid nl-main nl-workspace py-3 py-lg-4">
    <h1 class="nl-heading mb-3"><?= t('events.title') ?></h1>
    <details class="nl-top-panel" open>
        <summary><?= t('types.summary') ?></summary>
        <div class="nl-top-panel-grid">
            <div class="card">
                <div class="card-header py-2"><strong><?= t('types.summary') ?></strong></div>
                <div class="card-body py-2" id="statsPanel">-</div>
            </div>
        </div>
    </details>

    <div class="card">
        <div class="card-header py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <strong><i class="bi bi-calendar-event"></i> <?= t('events.title') ?></strong>
            <div class="d-flex gap-1">
                <?php if ($idoltrackOn): ?>
                <button class="btn btn-outline-primary btn-sm" onclick="openIdoltrack()">
                    <i class="bi bi-cloud-download"></i> <?= t('events.idoltrack_import') ?>
                </button>
                <?php endif; ?>
                <button class="btn btn-primary btn-sm" onclick="showForm()">
                    <i class="bi bi-plus-lg"></i> <?= t('events.add') ?>
                </button>
            </div>
        </div>
        <div class="nl-event-search">
            <label class="form-label small mb-0" for="eventSearch"><?= t('common.search') ?></label>
            <input type="search" id="eventSearch" class="form-control" aria-controls="eventList">
        </div>
        <div class="card-body p-0">
            <div class="alert alert-info small m-2 d-none" id="ticketSetupHint">
                <?= t('events.ticket_setup_hint') ?> <a href="types.php"><?= t('types.title') ?></a>
            </div>
            <table class="table table-hover mb-0 nl-card-table">
                <thead>
                    <tr>
                        <th style="width:150px"><?= t('events.date_range') ?></th>
                        <th><?= t('events.name') ?></th>
                        <th class="text-center" style="width:70px"><?= t('events.items_count') ?></th>
                        <th class="text-end" style="width:120px"><?= t('events.total_spent') ?></th>
                        <th class="text-center" style="width:130px"><?= t('events.ticket_status') ?></th>
                        <th style="width:124px"></th>
                    </tr>
                </thead>
                <tbody id="eventList">
                    <tr><td colspan="6" class="text-center text-muted py-4"><?= t('common.loading') ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Form Modal -->
<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formTitle"><?= t('events.add') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="eventForm">
                    <input type="hidden" id="eId">
                    <input type="hidden" id="eItId">
                    <input type="hidden" id="eItSlug">
                    <div class="alert alert-light border small py-1 px-2 mb-2 d-none" id="eItSource">
                        <i class="bi bi-link-45deg"></i> <?= t('events.idoltrack_linked') ?>
                        <a href="#" target="_blank" rel="noopener" id="eItLink" class="text-decoration-none"></a>
                        · <a href="#" class="text-danger text-decoration-none" onclick="unlinkIdoltrack(); return false;"><?= t('events.idoltrack_unlink') ?></a>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small"><?= t('events.name') ?> *</label>
                        <input type="text" class="form-control form-control-sm" id="eName" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small"><?= t('events.start_date') ?> *</label>
                            <input type="date" class="form-control form-control-sm" id="eDate" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small"><?= t('events.end_date') ?></label>
                            <input type="date" class="form-control form-control-sm" id="eEnd">
                        </div>
                    </div>
                    <div class="form-text small mb-2"><?= t('events.end_date_hint') ?></div>
                    <div class="mb-2">
                        <label class="form-label small"><?= t('events.description') ?></label>
                        <input type="text" class="form-control form-control-sm" id="eDesc">
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="eFree">
                        <label class="form-check-label small" for="eFree"><?= t('events.is_free_entry') ?></label>
                        <div class="form-text small"><?= t('events.free_entry_hint') ?></div>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="eNotAttended">
                        <label class="form-check-label small" for="eNotAttended"><?= t('events.is_not_attended') ?></label>
                        <div class="form-text small"><?= t('events.not_attended_hint') ?></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
                <button type="button" class="btn btn-primary btn-sm" onclick="saveEvent()">
                    <i class="bi bi-check-lg"></i> <?= t('common.save') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<?php if ($idoltrackOn): ?>
<!-- Idol Track Import Modal (hidden when switched off in Settings) -->
<div class="modal fade" id="idoltrackModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-cloud-download"></i> <?= t('events.idoltrack_import') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <input type="search" class="form-control form-control-sm flex-grow-1" style="min-width:200px" id="itSearch" placeholder="<?= htmlspecialchars(t('events.idoltrack_search')) ?>">
                    <div class="btn-group btn-group-sm" role="group" aria-label="<?= t('dashboard.period') ?>">
                        <input type="radio" class="btn-check" name="itWhen" id="itWhenAll" value="all" checked>
                        <label class="btn btn-outline-secondary" for="itWhenAll"><?= t('events.idoltrack_all') ?></label>
                        <input type="radio" class="btn-check" name="itWhen" id="itWhenPast" value="past">
                        <label class="btn btn-outline-secondary" for="itWhenPast"><?= t('events.idoltrack_past') ?></label>
                        <input type="radio" class="btn-check" name="itWhen" id="itWhenUp" value="upcoming">
                        <label class="btn btn-outline-secondary" for="itWhenUp"><?= t('events.idoltrack_upcoming') ?></label>
                    </div>
                </div>
                <div class="alert alert-warning small py-1 px-2 mb-2 d-none" id="itStale"><?= t('events.idoltrack_stale') ?></div>
                <div class="list-group list-group-flush" id="itList">
                    <div class="text-center text-muted py-4"><?= t('common.loading') ?></div>
                </div>
            </div>
            <div class="modal-footer justify-content-between py-1">
                <span class="stat-muted"><?= t('events.idoltrack_source') ?> <a href="https://idoltrack.thaicyberpoint.com" target="_blank" rel="noopener">Idol Track</a> <span id="itCount"></span></span>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= t('events.confirm_delete') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><?= t('events.delete_q') ?> <strong id="delName"></strong>?</p>
                <p class="text-warning small d-none" id="delWarn"></p>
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
<script src="assets/sync.js?v=<?= APP_VERSION ?>"></script>
<script>
const $ = id => document.getElementById(id);
const fmt = n => new Intl.NumberFormat('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n);
// Date label: single day, or "start – end" for multi-day events.
const dateRange = ev => ev.end_date && ev.end_date !== ev.event_date
    ? `${ev.event_date} – ${ev.end_date}` : ev.event_date;
const IDOLTRACK_URL = <?= json_encode(IDOLTRACK_BASE_URL) ?>;
const IDOLTRACK_ENABLED = <?= json_encode($idoltrackOn) ?>; // Settings → Import from Idol Track
let allEvents = [];
let ticketTypesCount = 0;

// Ticket status per event: 'not_attended' (didn't go), 'free' (free entry), 'ok' (ticket item linked), or 'missing'.
const ticketStatus = ev => ev.is_not_attended == 1 ? 'not_attended' : (ev.is_free_entry == 1 ? 'free' : (ev.ticket_items_count > 0 ? 'ok' : 'missing'));

document.addEventListener('DOMContentLoaded', loadEvents);
$('eventSearch').addEventListener('input', renderTable);
$('eFree').addEventListener('change', () => { if ($('eFree').checked) $('eNotAttended').checked = false; });
$('eNotAttended').addEventListener('change', () => { if ($('eNotAttended').checked) $('eFree').checked = false; });

async function loadEvents() {
    const res = await fetch('api.php?action=event_list').then(r => r.json());
    allEvents = res.events || [];
    ticketTypesCount = res.ticket_types_count || 0;
    $('ticketSetupHint').classList.toggle('d-none', ticketTypesCount > 0);
    renderTable();
    renderStats();
}

function ticketBadge(ev) {
    if (ticketTypesCount === 0) {
        return `<span class="text-muted">-</span>`;
    }
    const status = ticketStatus(ev);
    if (status === 'not_attended') {
        return `<span class="badge bg-secondary"><i class="bi bi-slash-circle"></i> ${t('events.ticket_not_attended')}</span>`;
    }
    if (status === 'free') {
        return `<span class="badge bg-secondary"><i class="bi bi-door-open"></i> ${t('events.ticket_free')}</span>`;
    }
    if (status === 'ok') {
        return `<span class="badge bg-success"><i class="bi bi-ticket-perforated"></i> ${t('events.ticket_ok')}</span>`;
    }
    return `<span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle"></i> ${t('events.ticket_missing')}</span>`;
}

function renderTable() {
    if (allEvents.length === 0) {
        $('eventList').innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">${t('events.none')}</td></tr>`;
        return;
    }

    const query = $('eventSearch').value.trim().toLocaleLowerCase();
    const results = allEvents.filter(ev => [ev.name, ev.description, dateRange(ev)]
        .some(value => (value || '').toLocaleLowerCase().includes(query)));
    if (results.length === 0) {
        $('eventList').innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">${t('items.no_match')}</td></tr>`;
        return;
    }
    $('eventList').innerHTML = results.map(ev => {
        const autoBtn = ev.unassigned_same_date > 0
            ? `<button class="btn btn-outline-secondary btn-sm px-1 py-0 ms-1" onclick="autoAssign(${ev.id}, ${ev.unassigned_same_date}, '${escJs(dateRange(ev))}')"
                title="${t('events.auto_assign')}"><i class="bi bi-link-45deg"></i> ${ev.unassigned_same_date}</button>`
            : '';
        return `<tr>
            <td class="text-nowrap">${dateRange(ev)}${autoBtn}</td>
            <td>
                <strong>${escHtml(ev.name)}</strong>${IDOLTRACK_ENABLED && ev.idoltrack_slug ? ` <a href="${IDOLTRACK_URL}/event/${encodeURIComponent(ev.idoltrack_slug)}" target="_blank" rel="noopener" class="text-decoration-none small" title="Idol Track"><i class="bi bi-box-arrow-up-right"></i></a>` : ''}
                ${ev.description ? `<div class="stat-muted">${escHtml(ev.description)}</div>` : ''}
            </td>
            <td class="text-center">
                ${ev.items_count > 0
                    ? `<a href="items.php?event_id=${ev.id}" class="text-decoration-none">${ev.items_count}</a>`
                    : `<span class="text-muted">0</span>`}
            </td>
            <td class="text-end">${ev.total_price > 0 ? '฿' + fmt(ev.total_price) : '-'}</td>
            <td class="text-center">${ticketBadge(ev)}</td>
            <td class="text-end">
                <button class="btn nl-row-action btn-outline-primary btn-sm" onclick="editEvent(${ev.id})" title="${t('common.edit')}"><i class="bi bi-pencil"></i></button>
                <button class="btn nl-row-action btn-outline-danger btn-sm" onclick="deleteEvent(${ev.id}, '${escJs(ev.name)}', ${ev.items_count})" title="${t('common.delete')}"><i class="bi bi-trash"></i></button>
            </td>
        </tr>`;
    }).join('');
}

function renderStats() {
    const total = allEvents.length;
    const withItems = allEvents.filter(e => e.items_count > 0).length;
    const totalSpend = allEvents.reduce((s, e) => s + (e.total_price || 0), 0);
    const missingTicket = ticketTypesCount > 0 ? allEvents.filter(e => ticketStatus(e) === 'missing').length : null;
    $('statsPanel').innerHTML = `
        <div>${t('events.stat_total')}: <strong>${total}</strong></div>
        <div>${t('events.stat_with_items')}: <strong>${withItems}</strong></div>
        ${missingTicket !== null ? `<div class="${missingTicket > 0 ? 'text-danger' : ''}">${t('events.stat_no_ticket')}: <strong>${missingTicket}</strong></div>` : ''}
        <div>${t('events.stat_spend')}: <strong>฿${fmt(totalSpend)}</strong></div>
    `;
}

// --- CRUD ---
function showForm() {
    $('eId').value = '';
    $('eventForm').reset();
    setIdoltrackSource(null, null);
    $('formTitle').textContent = t('events.add');
    new bootstrap.Modal($('formModal')).show();
}

function editEvent(id) {
    const ev = allEvents.find(x => x.id == id);
    if (!ev) return;
    $('eId').value = ev.id;
    $('eName').value = ev.name;
    $('eDate').value = ev.event_date;
    $('eEnd').value = ev.end_date || '';
    $('eDesc').value = ev.description || '';
    $('eFree').checked = ev.is_free_entry == 1;
    $('eNotAttended').checked = ev.is_not_attended == 1;
    setIdoltrackSource(ev.idoltrack_id, ev.idoltrack_slug);
    $('formTitle').textContent = t('events.edit_prefix', { name: ev.name });
    new bootstrap.Modal($('formModal')).show();
}

async function saveEvent() {
    const form = $('eventForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }

    const body = new FormData();
    body.append('action', 'event_save');
    const id = $('eId').value;
    if (id) body.append('id', id);
    body.append('name', $('eName').value);
    body.append('event_date', $('eDate').value);
    body.append('end_date', $('eEnd').value);
    body.append('description', $('eDesc').value);
    body.append('is_free_entry', $('eFree').checked ? '1' : '0');
    body.append('is_not_attended', $('eNotAttended').checked ? '1' : '0');
    if (IDOLTRACK_ENABLED) { // when off, omit the fields so the server keeps any existing link
        body.append('idoltrack_id', $('eItId').value || '0');
        body.append('idoltrack_slug', $('eItSlug').value);
    }

    const res = await fetch('api.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    bootstrap.Modal.getInstance($('formModal')).hide();
    loadEvents();
    notifyDataChanged('events');
}

function deleteEvent(id, name, itemsCount) {
    $('delId').value = id;
    $('delName').textContent = name;
    const warn = $('delWarn');
    if (itemsCount > 0) {
        warn.textContent = t('events.delete_warn', { n: itemsCount });
        warn.classList.remove('d-none');
    } else {
        warn.classList.add('d-none');
    }
    new bootstrap.Modal($('deleteModal')).show();
}

async function confirmDelete() {
    const body = new FormData();
    body.append('action', 'event_delete');
    body.append('id', $('delId').value);
    await fetch('api.php', { method: 'POST', body });
    bootstrap.Modal.getInstance($('deleteModal')).hide();
    loadEvents();
    notifyDataChanged('events');
}

async function autoAssign(eventId, count, date) {
    if (!confirm(t('events.auto_assign_confirm', { n: count, date: date }))) return;
    const body = new FormData();
    body.append('action', 'event_auto_assign');
    body.append('event_id', eventId);
    const res = await fetch('api.php', { method: 'POST', body }).then(r => r.json());
    if (res.error) { alert(res.error); return; }
    alert(t('events.auto_assign_done', { n: res.updated }));
    loadEvents();
}

// --- Import from Idol Track ---
// Picking an event only prefills the Add form; the user reviews and saves it.
// The source id/slug are saved with it, so the picker can mark it "already added".
let itEvents = null;   // loaded once per page view (server caches upstream for 10 min)

function setIdoltrackSource(id, slug) {
    $('eItId').value = id || '';
    $('eItSlug').value = slug || '';
    $('eItSource').classList.toggle('d-none', !id || !IDOLTRACK_ENABLED);
    const link = $('eItLink');
    if (slug) {
        link.href = `${IDOLTRACK_URL}/event/${encodeURIComponent(slug)}`;
        link.textContent = 'Idol Track';
        link.classList.remove('d-none');
    } else {
        link.classList.add('d-none');
    }
}

function unlinkIdoltrack() { setIdoltrackSource(null, null); }

async function openIdoltrack() {
    bootstrap.Modal.getOrCreateInstance($('idoltrackModal')).show();
    if (itEvents === null) {
        await loadIdoltrack();
    } else {
        renderIdoltrack();
    }
    $('itSearch').focus();
}

async function loadIdoltrack() {
    $('itList').innerHTML = `<div class="text-center text-muted py-4">${t('common.loading')}</div>`;
    try {
        const res = await fetch('api.php?action=idoltrack_events').then(r => r.json());
        if (res.error) throw new Error(res.error);
        itEvents = res.events || [];
        $('itStale').classList.toggle('d-none', !res.stale);
        renderIdoltrack();
    } catch (e) {
        itEvents = null; // retry on next open
        $('itList').innerHTML = `<div class="alert alert-danger small m-0">${escHtml(t('events.idoltrack_error'))}<div class="stat-muted">${escHtml(e.message)}</div></div>`;
    }
}

function itDateRange(ev) {
    return ev.end_date && ev.end_date !== ev.start_date ? `${ev.start_date} – ${ev.end_date}` : ev.start_date;
}

// Derived from the local list (not the server's linked_event_id) so it is current right after a save.
const itLinked = ev => allEvents.some(x => x.idoltrack_id === ev.id);

// A local event with the same name + start date that isn't linked yet — probably entered by hand.
function itMaybeDuplicate(ev) {
    const name = ev.name.trim().toLowerCase();
    return allEvents.some(x => !x.idoltrack_id && x.event_date === ev.start_date && x.name.trim().toLowerCase() === name);
}

function renderIdoltrack() {
    const q = $('itSearch').value.trim().toLowerCase();
    const when = document.querySelector('input[name="itWhen"]:checked').value;
    const today = new Date().toLocaleDateString('sv-SE'); // YYYY-MM-DD, local
    let list = itEvents.filter(ev => {
        if (when === 'past' && ev.start_date > today) return false;
        if (when === 'upcoming' && ev.end_date < today) return false;
        if (!q) return true;
        return ev.name.toLowerCase().includes(q)
            || (ev.venue || '').toLowerCase().includes(q)
            || ev.artists.some(a => a.toLowerCase().includes(q));
    });
    // Upcoming reads naturally soonest-first; past/all newest-first (server order).
    if (when === 'upcoming') list = [...list].reverse();

    $('itCount').textContent = `· ${list.length} / ${itEvents.length}`;
    if (list.length === 0) {
        $('itList').innerHTML = `<div class="text-center text-muted py-4">${t('events.idoltrack_none')}</div>`;
        return;
    }
    $('itList').innerHTML = list.slice(0, 200).map(ev => {
        const badges = [
            ev.is_cancelled ? `<span class="badge bg-danger">${t('events.idoltrack_cancelled')}</span>` : '',
            ev.is_postponed ? `<span class="badge bg-warning text-dark">${t('events.idoltrack_postponed')}</span>` : '',
            itLinked(ev) ? `<span class="badge bg-success"><i class="bi bi-check-lg"></i> ${t('events.idoltrack_already')}</span>`
                : (itMaybeDuplicate(ev) ? `<span class="badge bg-secondary">${t('events.idoltrack_maybe_dup')}</span>` : ''),
        ].join(' ');
        const shown = ev.artists.slice(0, 5).map(escHtml).join(', ');
        const more = ev.artists.length > 5 ? ` +${ev.artists.length - 5}` : '';
        return `<button type="button" class="list-group-item list-group-item-action py-2${itLinked(ev) ? ' opacity-75' : ''}" onclick="pickIdoltrack(${ev.id})">
            <div class="d-flex justify-content-between gap-2">
                <strong class="text-break">${escHtml(ev.name)}</strong>
                <span class="text-nowrap small text-muted">${itDateRange(ev)}</span>
            </div>
            ${ev.venue ? `<div class="stat-muted"><i class="bi bi-geo-alt"></i> ${escHtml(ev.venue)}</div>` : ''}
            ${shown ? `<div class="stat-muted"><i class="bi bi-people"></i> ${shown}${more}</div>` : ''}
            ${badges.trim() ? `<div class="mt-1">${badges}</div>` : ''}
        </button>`;
    }).join('');
}

function pickIdoltrack(id) {
    const ev = itEvents.find(x => x.id === id);
    if (!ev) return;
    if (itLinked(ev) && !confirm(t('events.idoltrack_confirm_again'))) return;
    const picker = $('idoltrackModal');
    // Open the form only once the picker has finished hiding, so the two backdrops don't overlap.
    picker.addEventListener('hidden.bs.modal', () => {
        showForm();
        $('eName').value = ev.name;
        $('eDate').value = ev.start_date;
        $('eEnd').value = ev.end_date !== ev.start_date ? ev.end_date : '';
        $('eDesc').value = ev.venue || '';
        setIdoltrackSource(ev.id, ev.slug);
    }, { once: true });
    bootstrap.Modal.getInstance(picker).hide();
}

let itSearchTimer;
if (IDOLTRACK_ENABLED) {
    $('itSearch').addEventListener('input', () => { clearTimeout(itSearchTimer); itSearchTimer = setTimeout(renderIdoltrack, 150); });
    document.querySelectorAll('input[name="itWhen"]').forEach(r => r.addEventListener('change', renderIdoltrack));
}

function escHtml(s) { const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }
function escJs(s) { return (s || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'"); }
</script>
</body>
</html>
