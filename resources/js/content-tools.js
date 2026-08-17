document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-word-tool]');

    if (!form) {
        return;
    }

    const output = document.querySelector('[data-word-results]');
    const status = document.querySelector('[data-word-status]');
    const submitButton = form.querySelector('button[type="submit"]');

    const buildEndpoint = () => {
        const tool = form.dataset.wordTool;
        const count = Number(form.querySelector('[name="count"]')?.value || 1);

        if (tool === 'random') {
            return `/api/random/${count}`;
        }

        if (tool === 'letter') {
            const letter = form.querySelector('[name="letter"]').value;
            return `/api/startwith/${encodeURIComponent(letter)}/${count}`;
        }

        const mode = form.querySelector('[name="mode"]').value;
        const length = Number(form.querySelector('[name="length"]').value);

        return `/api/${mode}/${length}/${count}`;
    };

    const renderWords = (words) => {
        output.replaceChildren();

        if (!Array.isArray(words) || words.length === 0) {
            const emptyState = document.createElement('p');
            emptyState.className = 'text-muted mb-0';
            emptyState.textContent = 'Aucun mot ne correspond à ces critères. Essayez un autre réglage.';
            output.appendChild(emptyState);
            return;
        }

        const list = document.createElement('ul');
        list.className = 'word-result-grid list-unstyled mb-0';

        words.forEach((word) => {
            const item = document.createElement('li');
            item.className = 'word-result-item';

            const name = document.createElement('strong');
            name.textContent = word.name;

            const category = document.createElement('span');
            category.className = 'text-muted small';
            category.textContent = word.categorie || 'Sans catégorie';

            item.append(name, category);
            list.appendChild(item);
        });

        output.appendChild(list);
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        submitButton.disabled = true;
        status.textContent = 'Recherche en cours…';

        try {
            const response = await fetch(buildEndpoint(), {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error('Réponse indisponible');
            }

            const words = await response.json();
            renderWords(words);
            status.textContent = `${words.length} ${words.length > 1 ? 'mots trouvés' : 'mot trouvé'}`;
        } catch (error) {
            output.replaceChildren();
            const message = document.createElement('p');
            message.className = 'text-danger mb-0';
            message.textContent = 'Le générateur est momentanément indisponible. Réessayez dans quelques instants.';
            output.appendChild(message);
            status.textContent = 'Une erreur est survenue';
        } finally {
            submitButton.disabled = false;
        }
    });
});
