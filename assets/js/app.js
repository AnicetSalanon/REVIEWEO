/* REVIEWEO - interactions côté client */
document.addEventListener('DOMContentLoaded', () => {
    initFilters();
    initLikes();
    initCritiqueForm();
    initReveal();
    initCountUp();
});

/* ---------- Apparition des éléments au défilement ---------- */
function initReveal() {
    const els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach(el => el.classList.add('visible'));
        return;
    }
    const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    // Décalage progressif : les cartes apparaissent les unes après les autres
    els.forEach((el, i) => {
        el.style.transitionDelay = (Math.min(i, 8) * 70) + 'ms';
        obs.observe(el);
    });
}

/* ---------- Compteurs animés (tableaux de bord) ---------- */
function initCountUp() {
    document.querySelectorAll('.count-up').forEach(el => {
        const target = parseFloat(el.textContent.replace(',', '.'));
        if (isNaN(target)) return;
        const decimals = (el.textContent.split('.')[1] || '').length;
        const start = performance.now(), duration = 900;
        const step = now => {
            const t = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = (target * eased).toFixed(decimals);
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
}

/* Petits cœurs qui s'envolent quand on like */
function heartBurst(btn) {
    for (let i = 0; i < 6; i++) {
        const h = document.createElement('i');
        h.className = 'bi bi-heart-fill heart-burst';
        h.style.left = (btn.offsetWidth / 2 - 8) + 'px';
        h.style.top = '4px';
        h.style.setProperty('--x', (Math.random() * 80 - 40) + 'px');
        h.style.setProperty('--y', (-30 - Math.random() * 40) + 'px');
        btn.appendChild(h);
        setTimeout(() => h.remove(), 800);
    }
}

/* ---------- Filtrage et tri dynamiques du listing ---------- */
function initFilters() {
    const list = document.getElementById('critiques-list');
    if (!list) return;

    const search = document.getElementById('f-search');
    const categorie = document.getElementById('f-categorie');
    const note = document.getElementById('f-note');
    const tri = document.getElementById('f-tri');
    const noResult = document.getElementById('no-result');
    const items = Array.from(list.querySelectorAll('.critique-item'));
    const ordreInitial = items.slice();

    function apply() {
        const q = search.value.trim().toLowerCase();
        const cat = categorie.value;
        const min = parseInt(note.value, 10);
        let visibles = 0;

        items.forEach(item => {
            const ok = (!q || item.dataset.titre.includes(q))
                && (!cat || item.dataset.categories.split(',').includes(cat))
                && parseInt(item.dataset.note, 10) >= min;
            const wasHidden = item.classList.contains('d-none');
            item.classList.toggle('d-none', !ok);
            if (ok && wasHidden) {
                item.classList.remove('filter-in'); void item.offsetWidth; item.classList.add('filter-in');
            }
            if (ok) visibles++;
        });
        noResult.classList.toggle('d-none', visibles > 0);

        // Tri : on réordonne les éléments du DOM
        let ordre = ordreInitial.slice();
        if (tri.value === 'date')  ordre.sort((a, b) => b.dataset.date.localeCompare(a.dataset.date));
        if (tri.value === 'note')  ordre.sort((a, b) => b.dataset.note - a.dataset.note);
        if (tri.value === 'likes') ordre.sort((a, b) => b.dataset.likes - a.dataset.likes);
        ordre.forEach(item => list.appendChild(item));
    }

    [search, categorie, note, tri].forEach(el => el.addEventListener('input', apply));
}

/* ---------- Like / unlike en AJAX ---------- */
function initLikes() {
    const token = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelectorAll('.btn-like').forEach(btn => {
        btn.addEventListener('click', async () => {
            btn.disabled = true;
            try {
                const body = new URLSearchParams({ id: btn.dataset.id });
                const res = await fetch(window.REVIEWEO.baseUrl + '/api/like.php', {
                    method: 'POST',
                    headers: { 'X-CSRF-Token': token },
                    body
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.error || 'Erreur');

                btn.querySelector('.like-count').textContent = data.count;
                btn.classList.toggle('btn-danger', data.liked);
                btn.classList.toggle('btn-outline-danger', !data.liked);
                const icon = btn.querySelector('i');
                icon.classList.toggle('bi-heart-fill', data.liked);
                icon.classList.toggle('bi-heart', !data.liked);
                btn.classList.remove('pop'); void btn.offsetWidth; btn.classList.add('pop');
                if (data.liked) heartBurst(btn);
            } catch (err) {
                alert(err.message);
            } finally {
                btn.disabled = false;
            }
        });
    });
}

/* ---------- Formulaire de critique : note et compteur en direct ---------- */
function initCritiqueForm() {
    const range = document.getElementById('note');
    const contenu = document.getElementById('contenu');
    if (range) {
        const out = document.getElementById('note-value');
        range.addEventListener('input', () => out.textContent = range.value);
    }
    if (contenu) {
        const count = document.getElementById('contenu-count');
        const update = () => count.textContent = contenu.value.length;
        contenu.addEventListener('input', update);
        update();
    }
}
