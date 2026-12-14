import { confirmDialog } from './confirm-dialog';

/**
 * [Indeks KAMI 6.19 / 6.26] Pengganti atribut inline on*="..." agar
 * Content-Security-Policy dapat berjalan tanpa 'unsafe-inline' untuk script.
 *
 * Atribut yang didukung:
 *   data-click="namaFungsi"        panggil window.namaFungsi saat diklik
 *   data-click-self="namaFungsi"   hanya jika yang diklik elemen itu sendiri (backdrop modal)
 *   data-change="namaFungsi"       saat event change
 *   data-input="namaFungsi"        saat event input
 *   data-args='[...]'              argumen JSON; token "$el" = elemen, "$event" = event
 *   data-dismiss="parent"          hapus elemen induk (tombol tutup notifikasi)
 *   data-hide="#selector"          tambahkan class "hidden" ke elemen target
 *   data-autosubmit                submit form induk saat nilai berubah
 *   form[data-confirm="pesan"]     minta konfirmasi lewat dialog (lihat confirm-dialog.js);
 *                                  opsional data-confirm-title, -ok, -variant (danger|warning|primary)
 *
 * Argumen dibaca dari atribut data-* (di-escape HTML oleh Blade), bukan
 * disisipkan ke kode JavaScript, sehingga data dari server tidak pernah
 * dieksekusi sebagai kode.
 */

function resolveArgs(el, event) {
    const raw = el.dataset.args;
    if (!raw) return [];

    let args;
    try {
        args = JSON.parse(raw);
    } catch {
        console.warn('data-args bukan JSON valid', el);
        return [];
    }

    return (Array.isArray(args) ? args : [args]).map((arg) => {
        if (arg === '$el') return el;
        if (arg === '$event') return event;
        return arg;
    });
}

function invoke(name, el, event) {
    const fn = window[name];
    if (typeof fn !== 'function') {
        console.warn(`Fungsi ${name} tidak ditemukan`);
        return;
    }
    fn.apply(el, resolveArgs(el, event));
}

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    const dismiss = target.closest('[data-dismiss]');
    if (dismiss && dismiss.dataset.dismiss === 'parent') {
        dismiss.parentElement?.remove();
        return;
    }

    const hide = target.closest('[data-hide]');
    if (hide) {
        document.querySelector(hide.dataset.hide)?.classList.add('hidden');
    }

    const clickEl = target.closest('[data-click]');
    if (clickEl) {
        invoke(clickEl.dataset.click, clickEl, event);
    }

    const selfEl = target.closest('[data-click-self]');
    if (selfEl && event.target === selfEl) {
        invoke(selfEl.dataset.clickSelf, selfEl, event);
    }
});

document.addEventListener('change', (event) => {
    const el = event.target instanceof Element ? event.target : null;
    if (!el) return;

    if (el.hasAttribute('data-autosubmit') && el.form) {
        el.form.requestSubmit ? el.form.requestSubmit() : el.form.submit();
        return;
    }

    if (el.dataset.change) {
        invoke(el.dataset.change, el, event);
    }
});

document.addEventListener('input', (event) => {
    const el = event.target instanceof Element ? event.target : null;
    if (el && el.dataset.input) {
        invoke(el.dataset.input, el, event);
    }
});

document.addEventListener('submit', (event) => {
    const form = event.target instanceof HTMLFormElement ? event.target : null;
    if (!form || !form.dataset.confirm) return;

    // Sudah dikonfirmasi lewat dialog → biarkan terkirim.
    if (form.dataset.confirmed === '1') {
        delete form.dataset.confirmed;
        return;
    }

    event.preventDefault();

    confirmDialog({
        title: form.dataset.confirmTitle || 'Konfirmasi',
        message: form.dataset.confirm,
        okLabel: form.dataset.confirmOk || 'Ya, lanjutkan',
        variant: form.dataset.confirmVariant || 'primary',
    }).then((ok) => {
        if (ok) {
            form.dataset.confirmed = '1';
            form.requestSubmit ? form.requestSubmit(event.submitter ?? undefined) : HTMLFormElement.prototype.submit.call(form);
        } else if (form.querySelector('[data-autosubmit]')) {
            // Kembalikan pilihan dropdown auto-submit bila konfirmasi dibatalkan.
            form.reset();
        }
    });
});
