/**
 * Dialog konfirmasi bergaya aplikasi, pengganti window.confirm() bawaan browser.
 *
 * Dipakai lewat atribut pada <form>:
 *   data-confirm="Pesan"                 (wajib) isi pesan
 *   data-confirm-title="Judul"           (opsional) default "Konfirmasi"
 *   data-confirm-ok="Ya, hapus"          (opsional) label tombol aksi
 *   data-confirm-variant="danger|warning|primary"  (opsional) warna, default primary
 *
 * [Indeks KAMI 6.26] Semua teks dimasukkan lewat textContent, bukan innerHTML,
 * sehingga nama/data dari server tidak pernah dieksekusi sebagai HTML/JS.
 */

const VARIANTS = {
    danger: {
        iconWrap: 'bg-rose-50 text-rose-600 ring-rose-100',
        button: 'bg-rose-600 hover:bg-rose-700 focus-visible:ring-rose-300',
        icon: 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z',
    },
    warning: {
        iconWrap: 'bg-amber-50 text-amber-600 ring-amber-100',
        button: 'bg-amber-500 hover:bg-amber-600 focus-visible:ring-amber-300',
        icon: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
    },
    primary: {
        iconWrap: 'bg-blue-50 text-[#1D4ED8] ring-blue-100',
        button: 'bg-[#1D4ED8] hover:bg-[#1E40AF] focus-visible:ring-blue-300',
        icon: 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z',
    },
};

const SVG_NS = 'http://www.w3.org/2000/svg';
let active = null;

function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
}

function buildIcon(path) {
    const svg = document.createElementNS(SVG_NS, 'svg');
    svg.setAttribute('class', 'w-6 h-6');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('stroke-width', '1.8');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('aria-hidden', 'true');
    const p = document.createElementNS(SVG_NS, 'path');
    p.setAttribute('stroke-linecap', 'round');
    p.setAttribute('stroke-linejoin', 'round');
    p.setAttribute('d', path);
    svg.appendChild(p);
    return svg;
}

/**
 * Tampilkan dialog dan kembalikan Promise<boolean>.
 */
export function confirmDialog({ title = 'Konfirmasi', message = '', okLabel = 'Ya, lanjutkan', cancelLabel = 'Batal', variant = 'primary' } = {}) {
    if (active) active.close(false);

    const style = VARIANTS[variant] ?? VARIANTS.primary;
    const previouslyFocused = document.activeElement;

    return new Promise((resolve) => {
        const overlay = el('div', 'fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm opacity-0 transition-opacity duration-150');
        const panel = el('div', 'w-full max-w-md rounded-3xl bg-white shadow-2xl border border-slate-200/80 p-6 scale-95 opacity-0 transition-all duration-150');
        panel.setAttribute('role', 'alertdialog');
        panel.setAttribute('aria-modal', 'true');

        const header = el('div', 'flex items-start gap-4');
        const iconWrap = el('div', `shrink-0 w-12 h-12 rounded-2xl ring-4 flex items-center justify-center ${style.iconWrap}`);
        iconWrap.appendChild(buildIcon(style.icon));

        const textWrap = el('div', 'min-w-0 pt-0.5');
        const titleEl = el('h3', 'text-base font-bold text-[#0A1120]', title);
        titleEl.id = `confirm-title-${Date.now()}`;
        const messageEl = el('p', 'mt-1.5 text-sm leading-relaxed text-slate-600 break-words', message);
        messageEl.id = `${titleEl.id}-desc`;
        panel.setAttribute('aria-labelledby', titleEl.id);
        panel.setAttribute('aria-describedby', messageEl.id);
        textWrap.append(titleEl, messageEl);
        header.append(iconWrap, textWrap);

        const actions = el('div', 'mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2');
        const cancelBtn = el('button', 'px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-sm font-semibold text-slate-700 cursor-pointer outline-none focus-visible:ring-4 focus-visible:ring-slate-200 transition-colors', cancelLabel);
        cancelBtn.type = 'button';
        const okBtn = el('button', `px-4 py-2.5 rounded-xl text-white text-sm font-semibold cursor-pointer outline-none focus-visible:ring-4 transition-colors ${style.button}`, okLabel);
        okBtn.type = 'button';
        actions.append(cancelBtn, okBtn);

        panel.append(header, actions);
        overlay.appendChild(panel);

        const previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        document.body.appendChild(overlay);

        requestAnimationFrame(() => {
            overlay.classList.remove('opacity-0');
            panel.classList.remove('scale-95', 'opacity-0');
        });

        const onKey = (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                close(false);
            } else if (event.key === 'Tab') {
                // Kunci fokus di dalam dialog
                const focusables = [cancelBtn, okBtn];
                const index = focusables.indexOf(document.activeElement);
                event.preventDefault();
                const next = event.shiftKey ? (index <= 0 ? focusables.length - 1 : index - 1) : (index + 1) % focusables.length;
                focusables[next].focus();
            }
        };

        function close(result) {
            document.removeEventListener('keydown', onKey, true);
            overlay.classList.add('opacity-0');
            panel.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                overlay.remove();
                document.body.style.overflow = previousOverflow;
                if (previouslyFocused instanceof HTMLElement) previouslyFocused.focus({ preventScroll: true });
            }, 150);
            active = null;
            resolve(result);
        }

        cancelBtn.addEventListener('click', () => close(false));
        okBtn.addEventListener('click', () => close(true));
        overlay.addEventListener('mousedown', (event) => {
            if (event.target === overlay) close(false);
        });
        document.addEventListener('keydown', onKey, true);

        active = { close };
        // Aksi berbahaya: fokus awal di "Batal" agar Enter tidak langsung mengeksekusi.
        (variant === 'danger' ? cancelBtn : okBtn).focus();
    });
}

window.confirmDialog = confirmDialog;
