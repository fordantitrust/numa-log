(() => {
    const $ = id => document.getElementById(id);
    const form = $('presetForm');
    const field = name => form.elements.namedItem(name);
    const modalNode = $('presetModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalNode);
    const list = $('presetList');
    const search = $('presetSearch');
    const add = $('presetAdd');
    const save = $('presetSave');
    const notice = $('presetNotice');
    const error = $('presetFormError');
    const money = new Intl.NumberFormat('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const normalize = value => String(value ?? '').normalize('NFKC').toLocaleLowerCase();
    let presets = [];
    let loaded = false;
    let request = 0;
    let trigger;

    async function api(url, body) {
        const res = await fetch(url, body ? {
            method: 'POST',
            body,
            headers: { 'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content },
            cache: 'no-store',
        } : { cache: 'no-store' });
        const data = await res.json();
        if (!res.ok || data.error) throw new Error(data.error || t('common.load_failed'));
        return data;
    }

    function showNotice(message, warning = false) {
        notice.textContent = message;
        notice.className = 'alert ' + (message ? (warning ? 'alert-warning' : 'alert-success') : 'd-none');
    }

    function showListMessage(message, retry = false) {
        const row = list.insertRow();
        const cell = row.insertCell();
        cell.colSpan = 7;
        cell.className = 'text-center text-body-secondary py-4';
        cell.textContent = message;
        if (retry) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-secondary ms-2';
            button.textContent = t('common.retry');
            button.addEventListener('click', loadPresets);
            cell.append(button);
        }
    }

    async function loadPresets() {
        const generation = ++request;
        try {
            const data = await api('api.php?action=preset_list');
            if (generation !== request) return;
            presets = data.presets;
            loaded = true;
            render();
        } catch (_) {
            if (generation !== request) return;
            loaded = false;
            list.replaceChildren();
            showListMessage(t('common.load_failed'), true);
        }
    }

    async function loadTypes() {
        try {
            const data = await api('api.php?action=type_list');
            const options = data.types.map(type => new Option(type.name, type.name));
            $('presetTypeList').replaceChildren(...options);
        } catch (_) {
            // The type remains editable if suggestions are temporarily unavailable.
        }
    }

    function render() {
        if (!loaded) return;
        const query = normalize(search.value).trim();
        const rows = presets.filter(preset => [preset.name, preset.type, preset.title]
            .some(value => normalize(value).includes(query)));
        list.replaceChildren();
        if (!rows.length) {
            showListMessage(t(presets.length ? 'items.no_match' : 'presets.empty'));
            return;
        }

        for (const [index, preset] of rows.entries()) {
            const row = list.insertRow();
            const cells = [index + 1, preset.name, preset.type, '฿' + money.format(preset.price_per_qty),
                preset.title || '—', preset.sort_order];
            for (const [column, value] of cells.entries()) {
                const cell = row.insertCell();
                cell.textContent = value;
                cell.classList.add('text-break', 'align-middle');
                if (column === 1) cell.classList.add('fw-semibold');
                if (column === 3 || column === 5) cell.classList.add('text-end', 'text-nowrap');
            }
            const actions = row.insertCell();
            actions.className = 'align-middle';
            const controls = document.createElement('div');
            controls.className = 'd-flex flex-wrap justify-content-md-end gap-2';
            controls.append(
                makeAction('common.clone', 'copy', 'secondary', button => openEditor('clone', preset, button), true),
                makeAction('common.edit', 'pencil', 'primary', button => openEditor('edit', preset, button)),
                makeAction('common.delete', 'trash', 'danger', button => deletePreset(preset, button)),
            );
            actions.append(controls);
        }
    }

    function makeAction(label, icon, color, callback, showLabel = false) {
        const action = document.createElement('button');
        action.type = 'button';
        action.className = 'btn nl-row-action btn-sm ms-0 btn-outline-' + color;
        action.title = t(label);
        action.setAttribute('aria-label', t(label));
        const graphic = document.createElement('i');
        graphic.className = 'bi bi-' + icon + (showLabel ? ' me-2' : '');
        graphic.setAttribute('aria-hidden', 'true');
        action.append(graphic);
        if (showLabel) action.append(t(label));
        action.addEventListener('click', () => callback(action));
        return action;
    }

    function openEditor(mode, preset, button) {
        form.reset();
        field('id').value = mode === 'edit' ? preset.id : '';
        if (preset) {
            field('name').value = mode === 'clone' ? t('presets.copy_name', { name: preset.name }) : preset.name;
            for (const key of ['type', 'price_per_qty', 'title', 'sort_order']) field(key).value = preset[key] ?? '';
        }
        $('presetFormTitle').textContent = t('presets.' + mode);
        error.classList.add('d-none');
        trigger = button;
        modal.show(button);
    }

    async function savePreset(event) {
        event.preventDefault();
        if (save.disabled || !form.reportValidity()) return;
        error.classList.add('d-none');
        showNotice('');
        save.disabled = true;
        const body = new FormData(form);
        if (!body.get('id')) body.delete('id');
        body.set('action', 'preset_save');
        try {
            const result = await api('api.php', body);
            if (!result.success) throw new Error(t('presets.save_failed'));
            save.disabled = false;
            modal.hide();
            search.value = '';
            if (result.warning === 'unknown_type') {
                showNotice(t('presets.unknown_type', { type: body.get('type').trim() }), true);
            } else {
                showNotice(t('presets.saved'));
            }
            notifyDataChanged('presets');
            await loadPresets();
        } catch (problem) {
            error.textContent = problem instanceof TypeError || problem instanceof SyntaxError ? t('presets.save_failed') : problem.message;
            error.classList.remove('d-none');
        } finally {
            save.disabled = false;
        }
    }

    async function deletePreset(preset, button) {
        if (!confirm(t('presets.delete_confirm', { name: preset.name }))) return;
        button.disabled = true;
        const body = new FormData();
        body.set('action', 'preset_delete');
        body.set('id', preset.id);
        try {
            const result = await api('api.php', body);
            if (!result.success) throw new Error(t('common.load_failed'));
            showNotice('');
            notifyDataChanged('presets');
            await loadPresets();
            if (!button.isConnected) search.focus();
        } catch (_) {
            showNotice(t('presets.delete_failed'), true);
        } finally {
            button.disabled = false;
        }
    }

    add.addEventListener('click', () => openEditor('add', null, add));
    form.addEventListener('submit', savePreset);
    search.addEventListener('input', render);
    modalNode.addEventListener('hide.bs.modal', event => {
        if (save.disabled) event.preventDefault();
    });
    modalNode.addEventListener('shown.bs.modal', () => {
        field('name').focus();
        field('name').select();
    });
    modalNode.addEventListener('hidden.bs.modal', () => {
        (trigger?.isConnected ? trigger : add).focus();
    });
    onDataChanged(kind => {
        if (kind === 'presets') loadPresets();
        if (kind === 'types') loadTypes();
    });
    loadPresets();
    loadTypes();
})();
