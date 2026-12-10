/* Utilidades compartidas por todas las pantallas: peticiones, avisos (toasts) y menús */
(() => {
    const BASE = document.documentElement.dataset.base.replace(/\/$/, '');
    const CSRF = {
        header: document.querySelector('meta[name=csrf-header]').content,
        token: document.querySelector('meta[name=csrf-token]').content,
    };

    // Escapa texto antes de meterlo en HTML, para que nadie pueda inyectar etiquetas
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // Petición al backend: GET si no hay datos, POST si los hay. Siempre manda el token CSRF.
    async function api(url, datos = null) {
        const opts = { headers: { 'X-Requested-With': 'XMLHttpRequest', [CSRF.header]: CSRF.token } };
        if (datos) {
            opts.method = 'POST';
            opts.body = datos instanceof FormData ? datos : new URLSearchParams(datos);
        }
        let r;
        try {
            r = await fetch(BASE + url, opts);
        } catch {
            return { ok: false, mensaje: 'Sin conexión con el servidor. Revisa tu red e intenta de nuevo.' };
        }
        if (r.status === 401) {
            location.href = BASE + '/login';
            return { ok: false };
        }
        return r.json().catch(() => ({ ok: false, mensaje: 'El servidor respondió con un error. Intenta de nuevo.' }));
    }

    /* ---------- Avisos (toasts) ---------- */
    const ICONOS = {
        ok: '<path d="M20 6L9 17l-5-5"/>',
        error: '<path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>',
        aviso: '<path d="M12 22a10 10 0 100-20 10 10 0 000 20zM12 6v6l4 2"/>',
    };
    const COLORES = { ok: 'text-estado-atendida bg-emerald-50', error: 'text-estado-falta bg-rose-50', aviso: 'text-uva-700 bg-uva-50' };

    function toast(mensaje, tipo = 'ok', ms = 4500) {
        const el = document.createElement('div');
        el.setAttribute('role', tipo === 'error' ? 'alert' : 'status');
        el.className = 'toast-entra pointer-events-auto flex w-full items-start gap-3 rounded-xl border border-linea bg-white p-3 pr-2 shadow-flotante';
        el.innerHTML = `<span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full ${COLORES[tipo]}"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">${ICONOS[tipo]}</svg></span>
            <p class="flex-1 py-1 text-sm text-tinta">${esc(mensaje)}</p>
            <button class="btn-fantasma grid h-7 w-7 place-items-center rounded-md" aria-label="Cerrar aviso"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg></button>`;
        const quitar = () => {
            el.style.transition = 'opacity .2s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 200);
        };
        el.querySelector('button').onclick = quitar;
        document.getElementById('toasts').appendChild(el);
        setTimeout(quitar, ms);
    }

    /* ---------- Menú lateral en celular ---------- */
    const lateral = document.getElementById('lateral');
    const fondo = document.getElementById('lateralFondo');
    const menu = abrir => {
        lateral.classList.toggle('-translate-x-full', !abrir);
        fondo.hidden = !abrir;
    };
    document.getElementById('btnMenu')?.addEventListener('click', () => menu(true));
    fondo?.addEventListener('click', () => menu(false));

    /* ---------- Panel de alertas (los datos llegan en la fase 10) ---------- */
    const btnAlertas = document.getElementById('btnAlertas');
    const panel = document.getElementById('panelAlertas');
    btnAlertas?.addEventListener('click', e => {
        e.stopPropagation();
        panel.hidden = !panel.hidden;
        btnAlertas.setAttribute('aria-expanded', String(!panel.hidden));
    });
    document.addEventListener('click', e => {
        if (panel && !panel.contains(e.target)) panel.hidden = true;
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && panel) panel.hidden = true;
    });

    // Lo que otras pantallas pueden usar: App.api(...), App.toast(...), App.esc(...)
    window.App = { BASE, api, toast, esc };
})();