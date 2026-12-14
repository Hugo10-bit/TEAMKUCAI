// TEAMKUCAI — Reusable Smooth Decision / Confirmation Modal
(function () {
    'use strict';

    let backdrop = null;
    let resolver = null;

    function ensureModal() {
        if (backdrop) return backdrop;
        backdrop = document.createElement('div');
        backdrop.className = 'tk-modal-backdrop';
        backdrop.setAttribute('role', 'dialog');
        backdrop.setAttribute('aria-modal', 'true');
        backdrop.innerHTML = `
            <div class="tk-modal">
                <div class="tk-modal-icon" id="tk-m-icon">?</div>
                <h3 id="tk-m-title">Konfirmasi</h3>
                <p id="tk-m-msg">Apakah kamu yakin ingin melanjutkan?</p>
                <div class="tk-modal-actions">
                    <button type="button" class="tk-btn-cancel" id="tk-m-cancel">Batal</button>
                    <button type="button" class="btn btn-gold" id="tk-m-ok" style="min-height:44px;font-size:0.85rem;">Ya, Lanjutkan</button>
                </div>
            </div>
        `;
        document.body.appendChild(backdrop);

        const finish = (val) => {
            backdrop.classList.remove('open');
            const fn = resolver;
            resolver = null;
            if (fn) fn(val);
        };

        backdrop.querySelector('#tk-m-cancel').addEventListener('click', () => finish(false));
        backdrop.querySelector('#tk-m-ok').addEventListener('click', () => finish(true));
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) finish(false);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && backdrop.classList.contains('open')) finish(false);
        });

        return backdrop;
    }

    window.tkConfirm = function (opts) {
        const el = ensureModal();
        const icon = el.querySelector('#tk-m-icon');
        const title = el.querySelector('#tk-m-title');
        const msg = el.querySelector('#tk-m-msg');
        const okBtn = el.querySelector('#tk-m-ok');
        const cancelBtn = el.querySelector('#tk-m-cancel');

        const danger = Boolean(opts && opts.danger);
        icon.textContent = danger ? '!' : '?';
        icon.classList.toggle('danger', danger);
        title.textContent = (opts && opts.title) || 'Konfirmasi';
        msg.textContent = (opts && opts.message) || 'Apakah kamu yakin ingin melanjutkan?';
        okBtn.textContent = (opts && opts.okText) || (danger ? 'Ya, Hapus' : 'Ya, Lanjutkan');
        cancelBtn.textContent = (opts && opts.cancelText) || 'Batal';

        okBtn.className = danger ? 'btn tk-btn-ok-danger' : 'btn btn-gold';
        okBtn.style.minHeight = '44px';
        okBtn.style.fontSize = '0.85rem';

        requestAnimationFrame(() => el.classList.add('open'));
        okBtn.focus();

        return new Promise((resolve) => {
            resolver = resolve;
        });
    };

    // Intercept all forms with data-confirm attribute
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        const msg = form.getAttribute('data-confirm');
        if (!msg || form.dataset.confirmed === '1') return;

        e.preventDefault();
        const ok = await window.tkConfirm({
            title: form.getAttribute('data-confirm-title') || 'Konfirmasi Aksi',
            message: msg,
            okText: form.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan',
            danger: form.getAttribute('data-confirm-danger') === '1',
        });

        if (ok) {
            form.dataset.confirmed = '1';
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.dataset.origText = submitBtn.textContent;
                submitBtn.textContent = 'Memproses...';
                submitBtn.style.opacity = '0.75';
            }
            setTimeout(() => form.submit(), 750);
        }
    });
})();
