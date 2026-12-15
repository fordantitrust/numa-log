(() => {
    const search = document.getElementById('help-search');
    const results = document.getElementById('help-results');
    const list = document.getElementById('help-result-list');
    const status = document.getElementById('help-result-status');
    const empty = document.getElementById('help-empty');
    const toc = document.getElementById('help-toc');
    const topics = [...document.querySelectorAll('.nl-help-article')];
    const normalize = value => value.normalize('NFKC').toLocaleLowerCase().replace(/\s+/g, ' ').trim();

    const entries = topics.flatMap(topic => {
        const title = topic.querySelector('h2').textContent.trim();
        const summary = topic.cloneNode(true);
        summary.querySelectorAll('.accordion').forEach(group => group.remove());
        const entry = { id: topic.id, title, text: normalize(summary.textContent) };
        const subtopics = [...topic.querySelectorAll('.accordion-button')].map(button => {
            const id = button.getAttribute('aria-controls');
            const panel = document.getElementById(id);
            return { id, title: button.textContent.trim(), topic: title, text: normalize(panel.textContent) };
        });
        return [entry, ...subtopics];
    });

    function renderSearch() {
        const query = normalize(search.value);
        results.hidden = !query;
        list.replaceChildren();
        status.textContent = '';
        if (!query) return;

        const words = query.split(' ');
        const matches = entries.map(entry => {
            const title = normalize(entry.title);
            if (words.every(word => title.includes(word))) return { entry, score: 2 };
            const text = normalize((entry.topic || '') + ' ' + title + ' ' + entry.text);
            return { entry, score: words.every(word => text.includes(word)) ? 1 : 0 };
        }).filter(result => result.score > 0).sort((a, b) => b.score - a.score);

        empty.hidden = matches.length !== 0;
        for (const { entry } of matches) {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.className = 'nl-help-result';
            link.href = '#' + entry.id;
            link.textContent = entry.title;
            if (entry.topic) {
                const parent = document.createElement('small');
                parent.textContent = entry.topic;
                link.append(parent);
            }
            item.append(link);
            list.append(item);
        }
        status.textContent = matches.length ? document.getElementById('help-results-title').textContent + ' (' + matches.length + ')' : empty.textContent;
    }

    function markTopic(topic) {
        const activeHref = '#' + (topic?.id || '');
        for (const link of toc.querySelectorAll('a')) {
            if (link.getAttribute('href') === activeHref) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        }
    }

    function showHash() {
        const target = document.getElementById(location.hash.slice(1));
        if (!target) return;
        markTopic(target.closest('.nl-help-article'));
        if (!target.classList.contains('accordion-collapse')) return;

        const button = target.previousElementSibling?.querySelector('.accordion-button');
        if (!button) return;
        const reveal = () => {
            button.focus({ preventScroll: true });
            button.scrollIntoView({ block: 'start' });
        };
        if (target.classList.contains('show')) {
            reveal();
        } else if (window.bootstrap) {
            target.addEventListener('shown.bs.collapse', reveal, { once: true });
            bootstrap.Collapse.getOrCreateInstance(target, { toggle: false }).show();
        }
    }

    toc.addEventListener('click', event => {
        const link = event.target.closest('a');
        if (!link) return;
        const target = document.getElementById(link.hash.slice(1));
        toc.open = false;
        target?.focus({ preventScroll: true });
    });

    search.closest('.nl-help-search').hidden = false;
    search.addEventListener('input', renderSearch);
    search.addEventListener('keydown', event => {
        if (event.key === 'Enter') list.querySelector('a')?.focus();
    });
    document.querySelector('.nl-help-main').addEventListener('click', event => {
        const link = event.target.closest('a[href^="#"]');
        if (!link) return;
        if (results.contains(link)) {
            const target = document.getElementById(link.hash.slice(1));
            if (target?.matches('.nl-help-article')) target.focus({ preventScroll: true });
        }
        if (link.hash === location.hash) showHash();
    });
    window.addEventListener('hashchange', showHash);
    showHash();
})();
