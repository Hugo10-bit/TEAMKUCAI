// TEAMKUCAI — Interactive Frontend Logic (i18n, Live World Poll, Carousel, Sellers Popover)

(function () {
    'use strict';

    const cfgEl = document.getElementById('tk-config');
    const cfg = cfgEl ? JSON.parse(cfgEl.textContent) : {};
    const brandName = (cfg.brandPrefix || 'TEAM') + (cfg.brandSuffix || 'KUCAI');
    const brandDomain = cfg.brandDomain || 'TEAMKUCAI.COM';
    const sinceYear = cfg.sinceYear || '2025';
    const tiktokHandle = cfg.tiktokHandle || '@teamkucai.official';
    const claimHashtags = cfg.claimHashtags || '#Growtopia #Growtopialive #teamkucai';

    const i18n = {
        en: {
            'nav-home': 'Home',
            'nav-events': 'Events',
            'nav-rules': 'Rules',
            'nav-socials': 'Socials',
            'nav-login': 'Login',
            'nav-account': 'Account',
            'hero-active': 'Active Now',
            'hero-offline': 'Maintenance',
            'hero-store': 'Buy/Sell BGLs?',
            'hero-sub': `Since ${sinceYear}.`,
            'world-label': 'CURRENT WORLD',
            'copy-label': 'Copy World Name',
            'copied-label': 'Copied!',
            'players-online': 'Players Online',
            'btn-rules': 'View Rules',
            'events-badge': 'SPECIAL EVENT',
            'events-title': 'Current Events',
            'events-desc': 'Join our latest events and win big rewards!',
            'events-all': 'All',
            'btn-claim-info': 'How to claim your event winnings?',
            'event-info': `<p class="event-info-title">Don't Miss Out on Extra Rewards While Playing in ${brandName} Blackjack (beje)</p><p>If you're competing in our PvP Blackjack games, make sure you're active in our exclusive events so you don't leave extra locks on the table.</p><p class="event-info-hl">Always screen-record your gameplay!</p><p>If you hit <strong>21 Gems</strong> on your very first round, you'll unlock an extra <strong>10x Multiplier</strong> on your wager!</p><p><strong>Example:</strong> Play 20 DLs, win 200 DLs extra on top of your normal match winnings!</p><p class="event-info-hl">How to Claim Your Reward? Check below:</p>`,
            'cstep-1': 'Post your full gameplay record on your TikTok account, without cuts and showing the exact /time inside the game.',
            'cstep-2': `Type the text "<strong>${brandDomain}</strong>" on your video directly as a form of watermark.`,
            'cstep-3': `Use <strong>${claimHashtags}</strong> and mention <strong>${tiktokHandle}</strong> in your post description / comment and type:<br><span class="claim-template">WORLD NAME :\nOWNER NAME :</span>`,
            'cstep-4': 'Wait 12 to 36 hours for your winnings to be paid. Enjoy!',
            'rules-overline': 'Fair Play',
            'rules-title': 'Game Rules',
            'rules-desc': 'Clear, transparent rules to ensure every game is fair for all players.',
            'yt-live-badge': 'LIVE',
            'yt-watch': 'Watch Now',
            'wa-title': 'Join our WhatsApp Channel',
            'wa-btn': 'Join Channel',
            'tt-btn': 'Follow',
            'wa-group-title': 'Join GRUP WA KUCAI',
            'wa-group-btn': 'Join Group',
            'partners-over': 'PARTNER TEAMS',
            'partners-title': 'OUR PARTNERS',
            'partners-desc': 'Looking for bigger bets or just a new table? Visit our partner teams.',
            'partners-live': 'Live world',
            'seller-btn': 'CHAT SELLER',
            'footer-tagline': `Since ${sinceYear}`,
            'footer-disclaimer': cfg.disclaimerEn || '',
            'footer-rights': 'All Rights Reserved.',
            'footer-legal': `${brandName}™ name, logo, and all associated branding are the exclusive property of ${brandName}. Unauthorized use is strictly prohibited.`,
            'toast-copied': 'World name copied to clipboard',
        },
        id: {
            'nav-home': 'Beranda',
            'nav-events': 'Event',
            'nav-rules': 'Aturan',
            'nav-socials': 'Sosial',
            'nav-login': 'Masuk',
            'nav-account': 'Akun',
            'hero-active': 'Aktif Sekarang',
            'hero-offline': 'Maintenance',
            'hero-store': 'Jual/Beli BGLs?',
            'hero-sub': `Tim paling terpercaya sejak ${sinceYear}.`,
            'world-label': 'DUNIA SAAT INI',
            'copy-label': 'Salin Nama Dunia',
            'copied-label': 'Tersalin!',
            'players-online': 'Pemain Online',
            'btn-rules': 'Lihat Aturan',
            'events-badge': 'EVENT SPESIAL',
            'events-title': 'Event Saat Ini',
            'events-desc': 'Ikuti event terbaru kami dan menangkan hadiah besar!',
            'events-all': 'Semua',
            'btn-claim-info': 'Bagaimana cara klaim hadiah event Anda?',
            'event-info': `<p class="event-info-title">Jangan Lewatkan Hadiah Tambahan Saat Bermain di ${brandName} Blackjack (BEJE)!</p><p>Jika kamu berkompetisi dalam game PvP Blackjack kami, pastikan kamu aktif mengikuti event eksklusif agar tidak melewatkan hadiah tambahan!</p><p class="event-info-hl">Selalu rekam layar (screen record) saat bermain!</p><p>Jika kamu mendapatkan <strong>21 Gems</strong> di ronde pertama, kamu akan mendapatkan <strong>Multiplier tambahan 10x</strong> untuk taruhanmu!</p><p><strong>Contoh:</strong> Bermain dengan taruhan 20 DLs, kamu bisa mendapatkan tambahan kemenangan sebesar 200 DLs di luar hadiah normal!</p><p class="event-info-hl">Bagaimana Cara Mengklaim Hadiahmu? Cek petunjuk di bawah:</p>`,
            'cstep-1': 'Posting rekaman full gameplay kamu di akun TikTok kamu, tanpa potongan dan menampilkan waktu (/time) yang akurat di dalam game.',
            'cstep-2': `Ketik teks "<strong>${brandDomain}</strong>" langsung di video Anda sebagai watermark.`,
            'cstep-3': `Gunakan <strong>${claimHashtags}</strong> dan mention <strong>${tiktokHandle}</strong> di deskripsi postingan atau kolom komentar, lalu ketik:<br><span class="claim-template">WORLD NAME :\nOWNER NAME :</span>`,
            'cstep-4': 'Tunggu 12–36 jam sampai hadiahmu dikirim. Selamat menikmati!',
            'rules-overline': 'Permainan Adil',
            'rules-title': 'Aturan Permainan',
            'rules-desc': 'Aturan yang jelas dan transparan untuk memastikan setiap permainan adil bagi semua pemain.',
            'yt-live-badge': 'LIVE',
            'yt-watch': 'Tonton Sekarang',
            'wa-title': 'Gabung WhatsApp Channel Kami',
            'wa-btn': 'Gabung Channel',
            'tt-btn': 'Ikuti',
            'wa-group-title': 'Gabung GRUP WA KUCAI',
            'wa-group-btn': 'Gabung Grup',
            'partners-over': 'TIM PARTNER',
            'partners-title': 'PARTNER KAMI',
            'partners-desc': 'Cari taruhan lebih besar atau sekadar meja baru? Kunjungi tim partner kami.',
            'partners-live': 'Dunia sekarang',
            'seller-btn': 'CHAT SELLER',
            'footer-tagline': `Tim Paling Terpercaya Sejak ${sinceYear}`,
            'footer-disclaimer': cfg.disclaimerId || '',
            'footer-rights': 'Semua Hak Dilindungi.',
            'footer-legal': `Nama ${brandName}™, logo, dan semua merek terkait adalah milik eksklusif ${brandName}. Penggunaan tanpa izin dilarang keras.`,
            'toast-copied': 'Nama dunia disalin ke clipboard',
        }
    };

    const LANG_KEY = 'teamkucai-lang';
    let currentLang = 'en';

    function applyLang(lang) {
        currentLang = i18n[lang] ? lang : 'en';
        try { localStorage.setItem(LANG_KEY, currentLang); } catch (_) {}
        document.documentElement.lang = currentLang;

        const btn = document.getElementById('lang-toggle');
        if (btn) btn.querySelector('.lang-text').textContent = currentLang.toUpperCase();

        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (typeof i18n[currentLang][key] === 'string') {
                el.innerHTML = i18n[currentLang][key];
            }
        });

        document.querySelectorAll('[data-en][data-id]').forEach(el => {
            el.textContent = el.getAttribute(currentLang === 'id' ? 'data-id' : 'data-en');
        });

        updateTimeAgo();
    }

    function showToast(msg) {
        const toast = document.getElementById('toast');
        if (!toast || !msg) return;
        toast.querySelector('.toast-msg').textContent = msg;
        toast.classList.add('show');
        clearTimeout(showToast.timer);
        showToast.timer = setTimeout(() => toast.classList.remove('show'), 3200);
    }
    window.tkToast = showToast;

    function updateTimeAgo() {
        const el = document.getElementById('world-updated');
        if (!el) return;
        const ts = parseFloat(el.getAttribute('data-timestamp'));
        if (!ts) return;

        const diff = Math.max(0, Date.now() / 1000 - ts);
        const days = Math.floor(diff / 86400);
        const hours = Math.floor((diff % 86400) / 3600);
        const mins = Math.floor((diff % 3600) / 60);
        const secs = Math.floor(diff % 60);

        const isId = currentLang === 'id';
        const u = isId ? { d: 'hari', h: 'jam', m: 'mnt', s: 'dtk' } : { d: 'd', h: 'h', m: 'min', s: 'sec' };
        const parts = [];
        if (days > 0) {
            parts.push(`${days} ${u.d}`);
            if (hours > 0) parts.push(`${hours} ${u.h}`);
        } else if (hours > 0) {
            parts.push(`${hours} ${u.h}`);
            if (mins > 0) parts.push(`${mins} ${u.m}`);
        } else if (mins > 0) {
            parts.push(`${mins} ${u.m}`);
            if (secs > 0) parts.push(`${secs} ${u.s}`);
        } else {
            parts.push(`${secs} ${u.s}`);
        }

        const timeStr = parts.join(' ');
        el.textContent = isId ? `Diperbarui ${timeStr} yang lalu` : `Updated ${timeStr} ago`;
    }

    document.addEventListener('DOMContentLoaded', () => {
        let stored = null;
        try { stored = localStorage.getItem(LANG_KEY); } catch (_) {}
        if (stored) {
            applyLang(stored);
        } else {
            const isIndo = navigator.language && navigator.language.toLowerCase().startsWith('id');
            applyLang(isIndo ? 'id' : 'en');
        }

        const langToggle = document.getElementById('lang-toggle');
        if (langToggle) {
            langToggle.addEventListener('click', () => applyLang(currentLang === 'id' ? 'en' : 'id'));
        }

        // Mobile Nav
        const toggle = document.getElementById('nav-toggle');
        const navLinks = document.getElementById('nav-links');
        if (toggle && navLinks) {
            const setOpen = (open) => {
                toggle.classList.toggle('open', open);
                navLinks.classList.toggle('open', open);
                toggle.setAttribute('aria-expanded', String(open));
                document.body.style.overflow = open ? 'hidden' : '';
            };
            toggle.addEventListener('click', () => setOpen(!navLinks.classList.contains('open')));
            navLinks.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setOpen(false)));
        }

        // Smooth scroll without hash clutter
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                const target = document.getElementById(link.getAttribute('href').slice(1));
                if (!target) return;
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Copy World Name
        const copyBtn = document.getElementById('copy-world-btn');
        if (copyBtn) {
            const copyIcon = copyBtn.querySelector('.copy-icon').innerHTML;
            const checkIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>';

            const fallbackCopy = (text) => {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); } catch (_) {}
                document.body.removeChild(ta);
            };

            const onSuccess = () => {
                const label = copyBtn.querySelector('.copy-label');
                const icon = copyBtn.querySelector('.copy-icon');
                copyBtn.classList.add('copied');
                label.textContent = i18n[currentLang]['copied-label'];
                icon.innerHTML = checkIcon;
                showToast(i18n[currentLang]['toast-copied']);
                clearTimeout(onSuccess.timer);
                onSuccess.timer = setTimeout(() => {
                    copyBtn.classList.remove('copied');
                    label.textContent = i18n[currentLang]['copy-label'];
                    icon.innerHTML = copyIcon;
                }, 2000);
            };

            copyBtn.addEventListener('click', () => {
                const worldName = document.getElementById('world-name').textContent.trim();
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(worldName).then(onSuccess).catch(() => {
                        fallbackCopy(worldName);
                        onSuccess();
                    });
                } else {
                    fallbackCopy(worldName);
                    onSuccess();
                }
            });
        }

        // Scroll Reveal
        const reveals = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
            reveals.forEach(el => observer.observe(el));
        } else {
            reveals.forEach(el => el.classList.add('visible'));
        }

        // Live World API polling every 10s
        const refreshWorld = async () => {
            if (document.hidden) return;
            try {
                const res = await fetch('/api/world', { cache: 'no-cache' });
                if (!res.ok) return;
                const data = await res.json();
                const nameEl = document.getElementById('world-name');
                if (nameEl && data.world) nameEl.textContent = data.world;

                const updatedEl = document.getElementById('world-updated');
                const ts = data.players_updated_at || data.updated_at;
                if (updatedEl && ts) updatedEl.setAttribute('data-timestamp', ts);

                const playersEl = document.getElementById('player-count');
                if (playersEl && data.players !== undefined) playersEl.textContent = data.players;
            } catch (_) {}
        };
        setInterval(refreshWorld, 10000);
        document.addEventListener('visibilitychange', refreshWorld);

        setInterval(updateTimeAgo, 1000);
        updateTimeAgo();

        // Event claim info toggle
        const btnClaimInfo = document.getElementById('btn-claim-info');
        const claimInfoContent = document.getElementById('claim-info-content');
        if (btnClaimInfo && claimInfoContent) {
            btnClaimInfo.addEventListener('click', () => {
                const isHidden = claimInfoContent.style.display === 'none' || !claimInfoContent.style.display;
                claimInfoContent.style.display = isHidden ? 'block' : 'none';
            });
        }

        // Events Carousel
        const carousel = document.getElementById('events-carousel');
        if (carousel) {
            const track = document.getElementById('events-track');
            const allSlides = Array.from(track.querySelectorAll('.event-slide'));
            const prevBtn = document.getElementById('event-prev');
            const nextBtn = document.getElementById('event-next');
            const pauseBtn = document.getElementById('event-pause');
            const currentEl = document.getElementById('event-current');
            const totalEl = document.getElementById('event-total');
            const tabs = carousel.querySelectorAll('.event-tab');
            const progress = carousel.querySelector('.events-progress');

            let filteredSlides = [...allSlides];
            let currentIndex = 0;
            let autoplayInterval = null;
            let isPaused = false;
            const AUTOPLAY_DELAY = 5000;

            function updateCounter() {
                const num = filteredSlides.length ? currentIndex + 1 : 0;
                currentEl.textContent = num < 10 ? '0' + num : num;
                const tot = filteredSlides.length;
                totalEl.textContent = tot < 10 ? '0' + tot : tot;
            }

            function fitTrack() {
                const slide = filteredSlides[currentIndex];
                const img = slide && slide.querySelector('img');
                if (!img || !img.complete || !img.naturalWidth) return;
                if (slide.offsetHeight > 0) track.style.height = slide.offsetHeight + 'px';
            }

            allSlides.forEach(s => {
                const img = s.querySelector('img');
                if (img) img.addEventListener('load', fitTrack);
            });
            window.addEventListener('resize', fitTrack);

            function showSlide(index) {
                allSlides.forEach(s => s.classList.remove('active'));
                if (!filteredSlides.length) return;
                currentIndex = ((index % filteredSlides.length) + filteredSlides.length) % filteredSlides.length;
                filteredSlides[currentIndex].classList.add('active');
                updateCounter();
                fitTrack();
                if (progress) {
                    progress.style.animation = 'none';
                    progress.offsetHeight;
                    progress.style.animation = '';
                }
            }

            function startAutoplay() {
                if (autoplayInterval) clearInterval(autoplayInterval);
                if (filteredSlides.length > 1) {
                    autoplayInterval = setInterval(() => showSlide(currentIndex + 1), AUTOPLAY_DELAY);
                }
                carousel.classList.remove('paused');
            }

            function stopAutoplay() {
                if (autoplayInterval) {
                    clearInterval(autoplayInterval);
                    autoplayInterval = null;
                }
            }

            if (prevBtn) prevBtn.addEventListener('click', () => { showSlide(currentIndex - 1); if (!isPaused) startAutoplay(); });
            if (nextBtn) nextBtn.addEventListener('click', () => { showSlide(currentIndex + 1); if (!isPaused) startAutoplay(); });
            if (pauseBtn) {
                pauseBtn.addEventListener('click', () => {
                    isPaused = !isPaused;
                    pauseBtn.querySelector('.pause-icon').style.display = isPaused ? 'none' : 'block';
                    pauseBtn.querySelector('.play-icon').style.display = isPaused ? 'block' : 'none';
                    if (isPaused) { stopAutoplay(); carousel.classList.add('paused'); }
                    else { startAutoplay(); }
                });
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    const filterType = tab.getAttribute('data-filter');
                    filteredSlides = filterType === 'all'
                        ? [...allSlides]
                        : allSlides.filter(s => s.getAttribute('data-game') === filterType);
                    allSlides.forEach(s => { s.classList.remove('active'); s.style.display = 'none'; });
                    filteredSlides.forEach(s => { s.style.display = ''; });
                    currentIndex = 0;
                    if (filteredSlides.length) showSlide(0);
                    if (!isPaused) startAutoplay();
                });
            });

            let touchStartX = 0;
            track.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
            track.addEventListener('touchend', (e) => {
                const diff = touchStartX - e.changedTouches[0].screenX;
                if (Math.abs(diff) > 50) {
                    showSlide(diff > 0 ? currentIndex + 1 : currentIndex - 1);
                    if (!isPaused) startAutoplay();
                }
            }, { passive: true });

            updateCounter();
            fitTrack();
            startAutoplay();
        }

        // Sellers Popover ("Buy/Sell BGLs?")
        const storesEl = document.getElementById('tk-stores');
        const sellers = storesEl ? JSON.parse(storesEl.textContent || '[]') : [];
        if (sellers.length) {
            let pop = null;
            const closePop = () => { if (pop) { pop.remove(); pop = null; document.removeEventListener('keydown', onEsc, true); } };
            const onEsc = (e) => { if (e.key === 'Escape') closePop(); };
            const openPop = (anchor) => {
                closePop();
                pop = document.createElement('div');
                pop.className = 'ts-pop';
                pop.setAttribute('role', 'menu');
                const h4 = document.createElement('h4');
                h4.textContent = currentLang === 'id' ? 'Pilih penjual' : 'Choose a seller';
                pop.appendChild(h4);

                sellers.forEach((s, i) => {
                    const a = document.createElement('a');
                    a.href = s.url;
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                    a.setAttribute('role', 'menuitem');
                    a.innerHTML = `<img src="${s.logo}" alt=""><div><b><span class="n">${i + 1}</span>${s.name}</b><small>${s.domain}</small></div><span class="go">→</span>`;
                    a.addEventListener('click', () => setTimeout(closePop, 50));
                    pop.appendChild(a);
                });

                document.body.appendChild(pop);
                const r = anchor.getBoundingClientRect();
                const left = Math.min(Math.max(12, r.left + r.width / 2 - pop.offsetWidth / 2), window.innerWidth - pop.offsetWidth - 12);
                let top = r.bottom + 8;
                if (top + pop.offsetHeight > window.innerHeight - 8) top = Math.max(8, r.top - pop.offsetHeight - 8);
                pop.style.left = left + 'px';
                pop.style.top = top + 'px';
                document.addEventListener('keydown', onEsc, true);
            };

            document.addEventListener('click', (e) => {
                const btn = e.target.closest && e.target.closest('[data-stores]');
                if (btn) { e.preventDefault(); pop ? closePop() : openPop(btn); return; }
                if (pop && !pop.contains(e.target)) closePop();
            }, true);
            window.addEventListener('scroll', closePop, { passive: true });
            window.addEventListener('resize', closePop);
        }

        // Partner live world polling
        const partnerEls = document.querySelectorAll('[data-partner-world]');
        if (partnerEls.length) {
            const loadPartners = () => {
                if (document.hidden) return;
                partnerEls.forEach(async (el) => {
                    const url = el.getAttribute('data-partner-world');
                    const fallback = el.getAttribute('data-fallback-world');
                    if (!url) {
                        if (fallback) el.textContent = fallback.toUpperCase();
                        return;
                    }
                    try {
                        const res = await fetch(url, { cache: 'no-cache' });
                        if (!res.ok) throw new Error(res.status);
                        const name = (await res.text()).trim();
                        if (!name || name.length > 40 || name.includes('<')) throw new Error('invalid');
                        el.textContent = name.toUpperCase();
                        el.classList.remove('is-offline');
                        el.dataset.loaded = '1';
                    } catch (_) {
                        if (!el.dataset.loaded) {
                            el.textContent = fallback ? fallback.toUpperCase() : (currentLang === 'id' ? 'Klik untuk kunjungi' : 'Tap to visit');
                            if (!fallback) el.classList.add('is-offline');
                        }
                    }
                });
            };
            loadPartners();
            setInterval(loadPartners, 30000);
        }
    });
})();

// --- Smooth Slide-Over Chat Drawer (Private & Public) ---
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const drawer = document.getElementById('chat-drawer');
        const backdrop = document.getElementById('chat-backdrop');
        const closeBtn = document.getElementById('chat-close');
        const titleEl = document.getElementById('chat-drawer-title');
        const authView = document.getElementById('chat-auth-view');
        const roomView = document.getElementById('chat-room-view');
        const seg = document.getElementById('chat-seg');
        const loginForm = document.getElementById('chat-login-form');
        const regForm = document.getElementById('chat-register-form');
        const errEl = document.getElementById('chat-auth-error');
        const userLabel = document.getElementById('chat-user-label');
        const adminLink = document.getElementById('chat-admin-link');
        const logoutBtn = document.getElementById('chat-logout-btn');
        const messagesEl = document.getElementById('chat-messages');
        const sendForm = document.getElementById('chat-send-form');
        const msgInput = document.getElementById('chat-msg-input');

        if (!drawer || !backdrop) return;

        const cfgEl = document.getElementById('tk-config');
        const cfg = cfgEl ? JSON.parse(cfgEl.textContent) : {};
        const brandName = (cfg.brandPrefix || 'TEAM') + (cfg.brandSuffix || 'KUCAI');

        let activeChannel = 'private';
        let currentUser = null;
        let pollTimer = null;

        const csrf = () => (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        const notify = (msg) => { if (typeof window.tkToast === 'function') window.tkToast(msg); };

        // Show server flash toast or post-logout toast on homepage load
        const toastEl = document.getElementById('toast');
        if (toastEl && toastEl.dataset.flash) {
            setTimeout(() => notify(toastEl.dataset.flash), 200);
        }
        try {
            const pendingToast = sessionStorage.getItem('tk-pending-toast');
            if (pendingToast) {
                sessionStorage.removeItem('tk-pending-toast');
                setTimeout(() => notify(pendingToast), 200);
            }
        } catch (_) {}

        const showError = (msg) => {
            if (!errEl) return;
            errEl.textContent = msg;
            errEl.classList.add('show');
        };
        const clearError = () => {
            if (!errEl) return;
            errEl.textContent = '';
            errEl.classList.remove('show');
        };

        const setAuthTab = (mode) => {
            clearError();
            seg.setAttribute('data-mode', mode);
            seg.querySelectorAll('.chat-seg-btn').forEach(b => {
                b.classList.toggle('active', b.getAttribute('data-auth-tab') === mode);
            });
            loginForm.style.display = mode === 'login' ? 'block' : 'none';
            regForm.style.display = mode === 'register' ? 'block' : 'none';
        };

        seg.querySelectorAll('.chat-seg-btn').forEach(btn => {
            btn.addEventListener('click', () => setAuthTab(btn.getAttribute('data-auth-tab')));
        });

        const escapeHtml = (str) => String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        const renderMessages = (list) => {
            if (!list || !list.length) {
                messagesEl.innerHTML = '<div class="chat-empty">Belum ada pesan. Mulai percakapan sekarang!</div>';
                return;
            }
            messagesEl.innerHTML = list.map(m => `
                <div class="chat-msg ${m.is_mine ? 'mine' : ''}">
                    <div class="chat-msg-meta">
                        <span>${escapeHtml(m.sender)}</span>
                        <span class="tm">${escapeHtml(m.time)}</span>
                    </div>
                    <div class="chat-msg-body">${escapeHtml(m.body)}</div>
                </div>
            `).join('');
            messagesEl.scrollTop = messagesEl.scrollHeight;
        };

        const fetchMessages = async () => {
            if (!currentUser || !drawer.classList.contains('open')) return;
            try {
                const res = await fetch(`/chat/messages?channel=${activeChannel}`, { cache: 'no-cache' });
                if (res.status === 401) {
                    currentUser = null;
                    updateView();
                    return;
                }
                const data = await res.json();
                if (data.ok) renderMessages(data.messages);
            } catch (_) {}
        };

        const updateView = () => {
            if (currentUser) {
                authView.style.display = 'none';
                roomView.style.display = 'flex';
                userLabel.textContent = currentUser.is_admin
                    ? `Admin (${currentUser.name})`
                    : currentUser.masked_whatsapp;
                if (adminLink) adminLink.style.display = currentUser.is_admin ? 'inline' : 'none';
                fetchMessages();
                clearInterval(pollTimer);
                pollTimer = setInterval(fetchMessages, 5000);
            } else {
                clearInterval(pollTimer);
                roomView.style.display = 'none';
                authView.style.display = 'block';
            }
        };

        const syncStatus = async () => {
            try {
                const res = await fetch('/chat/status', { cache: 'no-cache' });
                const data = await res.json();
                currentUser = data.authenticated ? data.user : null;
                updateView();
            } catch (_) {}
        };

        const openDrawer = (channel) => {
            activeChannel = channel === 'public' ? 'public' : 'private';
            titleEl.textContent = activeChannel === 'private'
                ? `${brandName} CHAT PRIVAT`
                : 'CHAT PUBLIK';
            clearError();
            backdrop.classList.add('open');
            drawer.classList.add('open');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            syncStatus();
        };

        const closeDrawer = () => {
            clearInterval(pollTimer);
            backdrop.classList.remove('open');
            drawer.classList.remove('open');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        };

        document.querySelectorAll('[data-open-chat]').forEach(btn => {
            btn.addEventListener('click', () => openDrawer(btn.getAttribute('data-open-chat')));
        });
        closeBtn.addEventListener('click', closeDrawer);
        backdrop.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && drawer.classList.contains('open')) closeDrawer();
        });

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearError();
            if (typeof window.tkConfirm === 'function') {
                const ok = await window.tkConfirm({
                    title: 'Konfirmasi Masuk',
                    message: 'Lanjutkan login menggunakan akun ini?',
                    okText: 'Ya, Masuk',
                });
                if (!ok) return;
            }
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'MEMPROSES...'; }
            await new Promise(r => setTimeout(r, 750));
            const fd = new FormData(loginForm);
            try {
                const res = await fetch('/chat/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf(),
                    },
                    body: JSON.stringify({
                        whatsapp: fd.get('whatsapp'),
                        password: fd.get('password'),
                    }),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    showError(data.message || 'Gagal masuk. Periksa nomor & kata sandi.');
                    return;
                }
                currentUser = data.user;
                loginForm.reset();
                if (data.user && data.user.is_admin && data.redirect_url) {
                    notify('Login Owner berhasil! Mengarahkan ke Admin Panel...');
                    setTimeout(() => { window.location.href = data.redirect_url; }, 850);
                    return;
                }
                updateView();
                notify('Login berhasil! Selamat datang kembali.');
            } catch (_) {
                showError('Koneksi gagal. Coba lagi.');
            } finally {
                if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'MASUK'; }
            }
        });

        regForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearError();
            if (typeof window.tkConfirm === 'function') {
                const ok = await window.tkConfirm({
                    title: 'Konfirmasi Pendaftaran',
                    message: 'Buat akun member baru dengan nomor WhatsApp ini?',
                    okText: 'Ya, Daftar',
                });
                if (!ok) return;
            }
            const submitBtn = regForm.querySelector('button[type="submit"]');
            const origHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'MEMPROSES...'; }
            await new Promise(r => setTimeout(r, 750));
            const fd = new FormData(regForm);
            try {
                const res = await fetch('/chat/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf(),
                    },
                    body: JSON.stringify({
                        whatsapp: fd.get('whatsapp'),
                        password: fd.get('password'),
                    }),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                    showError(firstErr || data.message || 'Pendaftaran gagal.');
                    return;
                }
                currentUser = data.user;
                regForm.reset();
                updateView();
                notify('Pendaftaran berhasil! Akun kamu sudah aktif.');
            } catch (_) {
                showError('Koneksi gagal. Coba lagi.');
            } finally {
                if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = origHtml; }
            }
        });

        logoutBtn.addEventListener('click', async () => {
            if (typeof window.tkConfirm === 'function') {
                const ok = await window.tkConfirm({
                    title: 'Konfirmasi Keluar',
                    message: 'Yakin ingin keluar dari akun kamu? Kamu harus login lagi untuk mengirim pesan.',
                    okText: 'Ya, Keluar',
                    danger: true,
                });
                if (!ok) return;
            }
            logoutBtn.disabled = true;
            logoutBtn.textContent = 'Keluar...';
            await new Promise(r => setTimeout(r, 750));
            try {
                await fetch('/chat/logout', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
                });
            } catch (_) {}
            currentUser = null;
            updateView();
            try { sessionStorage.setItem('tk-pending-toast', 'Logout berhasil! Silakan login kembali jika ingin chat.'); } catch (_) {}
            window.location.reload();
        });

        sendForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const body = msgInput.value.trim();
            if (!body) return;
            msgInput.value = '';
            try {
                const res = await fetch('/chat/messages', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf(),
                    },
                    body: JSON.stringify({ channel: activeChannel, body }),
                });
                if (res.ok) {
                    fetchMessages();
                    notify('Pesan berhasil dikirim!');
                }
            } catch (_) {}
        });
    });
})();
