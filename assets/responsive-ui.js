(() => {
    function enhanceTable(table) {
        const headers = [...(table.tHead?.rows[0]?.cells || [])];
        if (!headers.length) return;

        table.setAttribute('role', 'table');
        table.tHead.setAttribute('role', 'rowgroup');
        table.tHead.rows[0].setAttribute('role', 'row');
        headers.forEach(header => header.setAttribute('role', 'columnheader'));

        for (const body of table.tBodies) {
            body.setAttribute('role', 'rowgroup');
            const marked = new WeakSet();
            const enhanceRows = rows => {
                for (const row of rows) {
                    if (row.tagName !== 'TR' || marked.has(row)) continue;
                    marked.add(row);
                    row.setAttribute('role', 'row');
                    for (const [index, cell] of [...row.cells].entries()) {
                        cell.setAttribute('role', 'cell');
                        if (cell.colSpan > 1 || !headers[index]) continue;
                        const label = headers[index].textContent.trim();
                        const value = document.createElement('div');
                        value.className = 'nl-card-value';
                        value.append(...cell.childNodes);
                        if (label) {
                            const heading = document.createElement('span');
                            heading.className = 'nl-card-label d-md-none';
                            heading.textContent = label;
                            heading.setAttribute('aria-hidden', 'true');
                            cell.append(heading);
                        } else {
                            cell.classList.add('nl-card-unlabeled');
                        }
                        cell.append(value);
                        if (label === '#') cell.classList.add('nl-card-index');
                        if (index === 1) cell.classList.add('nl-card-primary');
                    }
                }
            };
            enhanceRows(body.rows);
            new MutationObserver(records => {
                for (const record of records) enhanceRows(record.addedNodes);
            }).observe(body, { childList: true });
        }
        table.classList.add('nl-card-enhanced');
    }

    function enhanceTabPicker(picker) {
        const list = document.getElementById(picker.dataset.tabList);
        if (!list || !window.bootstrap) return;
        const select = picker.querySelector('select');
        const buttons = new Map();
        for (const button of list.querySelectorAll('button[data-bs-toggle="pill"]')) {
            const id = button.dataset.bsTarget;
            buttons.set(id, button);
            const option = new Option(button.textContent.trim(), id);
            select.add(option);
            if (button.classList.contains('active')) select.value = id;
        }
        if (!buttons.size) return;
        select.addEventListener('change', () => {
            const button = buttons.get(select.value);
            if (button) bootstrap.Tab.getOrCreateInstance(button).show();
        });
        list.addEventListener('shown.bs.tab', event => {
            select.value = event.target.dataset.bsTarget;
        });
        picker.hidden = false;
        list.classList.add('nl-tabs-enhanced');
    }

    document.querySelectorAll('.nl-card-table').forEach(enhanceTable);
    document.querySelectorAll('.nl-tab-picker').forEach(enhanceTabPicker);
})();
