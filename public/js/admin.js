document.querySelectorAll('[data-sortable]').forEach((body) => {
    let dragged = null;
    let saving = false;

    const rowFrom = (target) => target?.closest?.('tr[data-id]') || null;

    body.addEventListener('dragstart', (event) => {
        dragged = rowFrom(event.target);
        if (!dragged) return;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', dragged.dataset.id);
        dragged.classList.add('is-dragging');
    });

    body.addEventListener('dragover', (event) => {
        const row = rowFrom(event.target);
        if (!dragged || !row || row === dragged) return;
        event.preventDefault();
        const after = event.clientY > row.getBoundingClientRect().top + row.getBoundingClientRect().height / 2;
        body.querySelectorAll('tr').forEach((item) => item.classList.remove('is-over'));
        row.classList.add('is-over');
        body.insertBefore(dragged, after ? row.nextElementSibling : row);
    });

    body.addEventListener('drop', (event) => event.preventDefault());

    body.addEventListener('dragend', async () => {
        body.querySelectorAll('tr').forEach((item) => item.classList.remove('is-over', 'is-dragging'));
        if (!dragged || saving) return;
        dragged = null;
        saving = true;
        const ids = [...body.querySelectorAll('tr[data-id]')].map((row) => Number(row.dataset.id));
        try {
            const response = await fetch(body.dataset.sortUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ ids }),
            });
            if (!response.ok) throw new Error('save failed');
        } catch (error) {
            window.alert('Urutan belum tersimpan. Muat ulang halaman, lalu coba lagi.');
        } finally {
            saving = false;
        }
    });
});

document.querySelector('[data-admin-nav]')?.addEventListener('click', (event) => {
    const side = document.getElementById('admin-nav');
    const open = side.classList.toggle('open');
    event.currentTarget.setAttribute('aria-expanded', open ? 'true' : 'false');
});
