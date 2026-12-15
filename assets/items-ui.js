let visibleItems = new Map();
let itemRequest = 0;

function setItemStatus(message, retry) {
    $('itemStatus').classList.toggle('d-none', !message);
    $('itemMessage').textContent = message;
    $('itemRetry').classList.toggle('d-none', !retry);
    $('itemRetry').onclick = retry || null;
}

function setupResponsiveItems() {
    $('itemCards').addEventListener('click', handleItemCard);
    $('itemSelectMode').addEventListener('click', () => {
        const active = $('itemSelectMode').getAttribute('aria-pressed') !== 'true';
        $('itemSelectMode').setAttribute('aria-pressed', String(active));
        $('itemCards').classList.toggle('nl-selecting', active);
        $('itemSelectAllWrap').classList.toggle('d-none', !active);
        $('itemSelectAllWrap').classList.toggle('d-inline-flex', active);
        if (!active) clearSelection();
    });
    ['itemSort', 'itemSortDir'].forEach(id => $(id).addEventListener('change', () => {
        currentSort = $('itemSort').value;
        currentDir = $('itemSortDir').value;
        updateSortIndicators();
        currentPage = 1;
        loadData();
    }));
    $('itemFilterToggle').addEventListener('click', () => {
        if ($('itemFilterPanel').classList.contains('nl-filter-open')) {
            applyItemFilters();
        } else {
            setFilterPanel(true);
        }
    });
    matchMedia('(min-width: 768px)').addEventListener('change', e => {
        if (e.matches && $('itemFilterPanel').classList.contains('nl-filter-open')) applyItemFilters(false);
    });
    $('filterForm').addEventListener('submit', e => {
        e.preventDefault();
        applyItemFilters(false);
    });
    $('itemForm').addEventListener('submit', e => {
        e.preventDefault();
        saveItem();
    });
    $('itemForm').addEventListener('input', updateItemTotal);
    $('formModal').addEventListener('hide.bs.modal', e => {
        if ($('itemSave').disabled) e.preventDefault();
    });
    $('formModal').addEventListener('show.bs.modal', () => {
        $('itemSaveError').classList.add('d-none');
        updateItemTotal();
        const trigger = document.activeElement;
        $('formModal').addEventListener('hidden.bs.modal', () => {
            if (trigger instanceof HTMLElement && trigger.isConnected) trigger.focus();
        }, { once: true });
    });
}

function setFilterPanel(open) {
    $('itemFilterPanel').classList.toggle('nl-filter-open', open);
    $('itemFilterToggle').setAttribute('aria-expanded', String(open));
    $('itemFilterChips').classList.toggle('d-none', open);
}

function applyItemFilters(restoreFocus = true) {
    setFilterPanel(false);
    if (restoreFocus) $('itemFilterToggle').focus();
    currentPage = 1;
    loadData();
}

function onItemFilterChange() {
    if ($('itemFilterPanel').classList.contains('nl-filter-open')) return;
    currentPage = 1;
    loadData();
}

function renderFilterChips() {
    const chips = $('itemFilterChips');
    chips.replaceChildren();
    const add = (label, value, remove) => {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'btn btn-outline-primary btn-sm nl-filter-chip';
        chip.textContent = label + ': ' + value + ' ×';
        chip.addEventListener('click', () => {
            remove();
            onItemFilterChange();
            (chips.firstElementChild || $('fSearch')).focus();
        });
        chips.append(chip);
    };
    const dateLabel = $('fDateField').selectedOptions[0].textContent;
    for (const [id, key] of [['fDateFrom', 'items.from'], ['fDateTo', 'items.to']]) {
        if ($(id).value) add(dateLabel + ' · ' + t(key), formatDate($(id).value), () => { $(id).value = ''; });
    }
    for (const [control, key] of [[msIdol, 'common.idol'], [msType, 'common.type'], [msEvent, 'events.event_label']]) {
        const selected = control?.getSelected() || [];
        for (const value of selected) add(t(key), value, () => control.setSelected(selected.filter(v => v !== value)));
    }
}

function updateSortIndicators() {
    $('itemSort').value = currentSort;
    $('itemSortDir').value = currentDir;
    document.querySelectorAll('th[data-sort]').forEach(th => {
        const active = th.dataset.sort === currentSort;
        th.classList.remove('sort-icon', 'sort-asc', 'sort-desc');
        th.classList.add(active ? 'sort-' + currentDir : 'sort-icon');
        th.setAttribute('aria-sort', active ? (currentDir === 'asc' ? 'ascending' : 'descending') : 'none');
    });
}

function updateItemTotal() {
    $('itemFormTotal').value = '฿' + formatNumber(Number($('itemPrice').value) * Number($('itemQty').value));
}

function renderItemCards(rows) {
    visibleItems = new Map(rows.map(row => [Number(row.id), row]));
    const cards = $('itemCards');
    if (!rows.length) {
        cards.innerHTML = '<p class="text-body-secondary py-3 text-center">' + t('items.no_data_found') + '</p>';
        return;
    }
    cards.innerHTML = rows.map(row => {
        const id = Number(row.id);
        const event = row.event_date || row.event_name
            ? '<div class="small">' + t('items.event_date') + ' · '
                + (row.event_date ? itemCardButton('eventDate', formatDate(row.event_date)) : '')
                + (row.event_name ? (row.event_id ? itemCardButton('event', row.event_name) : escHtml(row.event_name)) : '') + '</div>'
            : '';
        return '<article class="card nl-item-card" data-item-id="' + id + '">'
            + '<div class="d-flex justify-content-between align-items-start gap-2">'
            + '<label class="nl-item-select"><input type="checkbox" class="row-chk form-check-input m-0" data-id="' + id + '" aria-label="' + t('items.select_multiple') + '"></label>'
            + '<button type="button" class="btn nl-item-title me-auto" data-item-action="details">' + escHtml(row.title) + '</button>'
            + '<div class="dropdown"><button type="button" class="btn btn-light nl-item-menu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="' + t('common.actions') + '"><i class="bi bi-three-dots" aria-hidden="true"></i></button>'
            + '<ul class="dropdown-menu dropdown-menu-end">' + [['edit','common.edit'], ['clone','common.clone'], ['delete','common.delete']].map(([action, label]) =>
                '<li><button type="button" class="dropdown-item" data-item-action="' + action + '">' + t(label) + '</button></li>').join('')
            + '</ul></div></div>'
            + '<div class="d-flex flex-wrap gap-1">' + itemCardButton('idol', row.idol) + itemCardButton('type', row.type) + '</div>'
            + '<div class="small">' + t('items.order_date') + ' · ' + itemCardButton('orderDate', formatDate(row.order_date)) + '</div>'
            + event
            + '<div class="d-flex flex-wrap justify-content-between gap-2 mt-1"><span class="small text-body-secondary">'
            + formatInt(row.qty) + ' × ฿' + formatNumber(row.price_per_qty)
            + '</span><strong class="nl-item-money">฿' + formatNumber(row.total_price) + '</strong></div></article>';
    }).join('');
}

function itemCardButton(action, value) {
    return '<button type="button" class="btn btn-sm btn-link nl-card-filter" data-item-action="' + action + '">'
        + escHtml(value) + '</button>';
}

function handleItemCard(event) {
    const button = event.target.closest('[data-item-action]');
    if (!button) return;
    const row = visibleItems.get(Number(button.closest('[data-item-id]').dataset.itemId));
    if (!row) return;
    const id = Number(row.id);
    switch (button.dataset.itemAction) {
        case 'details': showItemDetails(row, button); break;
        case 'edit': editItem(id); break;
        case 'clone': cloneItem(id); break;
        case 'delete': deleteItem(id, row.title); break;
        case 'idol': filterByIdol(row.idol); break;
        case 'type': filterByType(row.type); break;
        case 'orderDate': filterByDate('order_date', row.order_date); break;
        case 'eventDate': filterByDate('event_date', row.event_date); break;
        case 'event': if (row.event_id) filterByEvent(row.event_id); break;
    }
}

function showItemDetails(row, trigger) {
    const body = $('itemDetailsBody');
    body.replaceChildren();
    const values = {
        'common.title': row.title,
        'common.idol': row.idol,
        'common.type': row.type,
        'items.order_date': formatDate(row.order_date),
        'items.event_date': formatDate(row.event_date),
        'events.event_label': row.event_name,
        'items.price_qty': '฿' + formatNumber(row.price_per_qty),
        'common.qty': formatInt(row.qty),
        'common.total': '฿' + formatNumber(row.total_price),
    };
    for (const [label, value] of Object.entries(values)) {
        const term = document.createElement('dt');
        const detail = document.createElement('dd');
        term.textContent = t(label);
        detail.textContent = value || '—';
        detail.className = 'text-break';
        body.append(term, detail);
    }
    const modal = $('itemDetails');
    modal.addEventListener('hidden.bs.modal', () => trigger.focus(), { once: true });
    bootstrap.Modal.getOrCreateInstance(modal).show();
}
