<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — TEAMKUCAI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/teamkucai-logo.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=Russo+One&family=Silkscreen&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/teamkucai.css') }}">
    <style>
        .adm-main { padding: 32px 0 72px; }
        .adm-grid { display: grid; gap: 22px; }
        .adm-card { padding: 24px; }
        .adm-card h2 {
            margin: 0 0 16px;
            font-family: var(--font-display);
            font-size: 1.25rem;
            color: var(--ice-50);
            letter-spacing: 0.03em;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .adm-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 14px;
        }
        .adm-field label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ice-200);
        }
        .adm-field input, .adm-field select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1.5px solid rgba(255, 205, 95, 0.34);
            background: rgba(34, 12, 0, 0.78);
            color: var(--ice-50);
            font: inherit;
            font-size: 0.94rem;
        }
        .adm-field input[type="file"] { padding-top: 8px; }
        .adm-field input:focus, .adm-field select:focus {
            outline: none;
            border-color: var(--ice-200);
        }
        .adm-check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 12px 0 16px;
            font-weight: 600;
            color: var(--ice-100);
        }
        .adm-check input { width: 18px; height: 18px; accent-color: var(--green); }
        .adm-flash {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 12px;
            background: rgba(62, 240, 166, 0.14);
            border: 1.5px solid rgba(62, 240, 166, 0.55);
            color: #c9ffe8;
            font-weight: 600;
        }
        .adm-err {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 12px;
            background: rgba(255, 93, 115, 0.16);
            border: 1.5px solid rgba(255, 93, 115, 0.55);
            color: #ffd6dc;
        }
        .adm-list { display: grid; gap: 10px; margin-bottom: 18px; }
        .adm-item {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(34, 12, 0, 0.65);
            border: 1px solid rgba(255, 205, 95, 0.24);
        }
        .adm-item-info { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .adm-item-info img { width: 52px; height: 36px; object-fit: cover; border-radius: 8px; border: 1px solid var(--line); }
        .adm-item-meta { font-size: 0.84rem; color: var(--text-dim); }
        .btn-sm { min-height: 36px; padding: 0 14px; font-size: 0.8rem; border-radius: 9px; }
        .btn-danger {
            background: rgba(255, 93, 115, 0.2);
            border: 1.5px solid rgba(255, 93, 115, 0.6);
            color: #ffd6dc;
        }
        .api-pill {
            font-family: ui-monospace, Consolas, monospace;
            font-size: 0.78rem;
            padding: 4px 10px;
            border-radius: 8px;
            background: rgba(34, 12, 0, 0.72);
            border: 1px solid rgba(255, 205, 95, 0.3);
            color: var(--ice-200);
        }
    </style>
</head>

<body>
    <div class="sky" aria-hidden="true">
        <div class="stars s1"></div>
        <div class="beams"></div>
    </div>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-logo">
            <img src="{{ asset('images/teamkucai-logo.svg') }}" alt="" class="nav-logo-img">
            <span>ADMIN<b>PANEL</b></span>
        </a>
        <div class="nav-actions">
            <a href="{{ route('home') }}" class="btn btn-ice btn-sm">Lihat Website</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
            </form>
        </div>
    </nav>

    <main class="adm-main">
        <div class="container">
            @if(session('status'))
                <div class="adm-flash">✓ {{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="adm-err">{{ $errors->first() }}</div>
            @endif

            <div class="adm-grid">
                <!-- 1. LIVE WORLD QUICK UPDATE -->
                <section class="panel adm-card">
                    <h2>
                        <span>1. Live World & Players Online</span>
                        <span class="api-pill">API: /api/world &amp; /api/world/name</span>
                    </h2>
                    <form method="POST" action="{{ route('admin.world.update') }}">
                        @csrf
                        <input type="hidden" name="players_auto_random_present" value="1">
                        <div class="adm-row">
                            <div class="adm-field">
                                <label for="world_name">Current World Name</label>
                                <input id="world_name" name="world_name" value="{{ $settings['world_name'] ?? 'KUCAIGOW1' }}" required>
                            </div>
                            <div class="adm-field">
                                <label for="players_min">Random Min Players</label>
                                <input id="players_min" type="number" min="0" name="players_min" value="{{ $settings['players_min'] ?? '10' }}" required>
                            </div>
                            <div class="adm-field">
                                <label for="players_max">Random Max Players</label>
                                <input id="players_max" type="number" min="0" name="players_max" value="{{ $settings['players_max'] ?? '30' }}" required>
                            </div>
                            <div class="adm-field">
                                <label for="players_online">Manual Players (jika random off)</label>
                                <input id="players_online" type="number" min="0" name="players_online" value="{{ $settings['players_online'] ?? '21' }}">
                            </div>
                        </div>
                        <div class="adm-row">
                            <div class="adm-field">
                                <label for="terms_line">Terms Line (pisah dengan |)</label>
                                <input id="terms_line" name="terms_line" value="{{ $settings['terms_line'] ?? 'QQ / CSN MIN 1 DL|BEJE MIN 1 DL|NO MAX|5% TAX' }}">
                            </div>
                        </div>
                        <label class="adm-check">
                            <input type="checkbox" name="players_auto_random" value="1" {{ ($settings['players_auto_random'] ?? '1') === '1' ? 'checked' : '' }}>
                            Auto Random Players Online (acak otomatis antara Min–Max setiap 12 detik)
                        </label>
                        <label class="adm-check">
                            <input type="checkbox" name="is_active" value="1" {{ ($settings['is_active'] ?? '1') === '1' ? 'checked' : '' }}>
                            Status Active Now (centang jika world sedang buka)
                        </label>
                        <button type="submit" class="btn btn-gold btn-sm">Update Live World</button>
                    </form>
                    <div style="margin-top: 16px; padding: 12px 14px; border-radius: 10px; background: rgba(34,12,0,0.65); border: 1px dashed rgba(255,205,95,0.3); font-size: 0.82rem; color: var(--text-dim);">
                        <strong style="color: var(--ice-50);">Auto-Update via Bot / Webhook:</strong>
                        <code>POST {{ url('/api/world/update') }}</code>
                        <div style="margin-top: 4px; font-family: ui-monospace, Consolas, monospace; color: var(--ice-200); overflow-wrap: anywhere;">
                            {"token": "{{ $settings['world_api_token'] ?? 'kucai-live-2026' }}", "world": "KUCAIGOW2", "players": 55}
                        </div>
                    </div>
                </section>

                <!-- 2. BRAND & SOCIAL LINKS -->
                <section class="panel adm-card">
                    <h2>2. Brand & Social Links</h2>
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        <div class="adm-row">
                            <div class="adm-field">
                                <label>Brand Prefix</label>
                                <input name="brand_prefix" value="{{ $settings['brand_prefix'] ?? 'TEAM' }}" required>
                            </div>
                            <div class="adm-field">
                                <label>Brand Suffix</label>
                                <input name="brand_suffix" value="{{ $settings['brand_suffix'] ?? 'KUCAI' }}" required>
                            </div>
                            <div class="adm-field">
                                <label>Watermark Domain</label>
                                <input name="brand_domain" value="{{ $settings['brand_domain'] ?? 'TEAMKUCAI.COM' }}" required>
                            </div>
                            <div class="adm-field">
                                <label>Since Year</label>
                                <input name="since_year" value="{{ $settings['since_year'] ?? '2025' }}" required>
                            </div>
                        </div>
                        <div class="adm-row">
                            <div class="adm-field">
                                <label>WhatsApp Channel URL</label>
                                <input name="whatsapp_url" value="{{ $settings['whatsapp_url'] ?? '' }}">
                            </div>
                            <div class="adm-field">
                                <label>YouTube Live URL</label>
                                <input name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}">
                            </div>
                            <div class="adm-field">
                                <label>YouTube Card Title</label>
                                <input name="youtube_title" value="{{ $settings['youtube_title'] ?? '' }}">
                            </div>
                        </div>
                        <div class="adm-row">
                            <div class="adm-field">
                                <label>TikTok URL</label>
                                <input name="tiktok_url" value="{{ $settings['tiktok_url'] ?? '' }}">
                            </div>
                            <div class="adm-field">
                                <label>TikTok Handle</label>
                                <input name="tiktok_handle" value="{{ $settings['tiktok_handle'] ?? '' }}">
                            </div>
                            <div class="adm-field">
                                <label>Grup WA Kucai URL</label>
                                <input name="wa_group_url" value="{{ $settings['wa_group_url'] ?? '' }}">
                            </div>
                            <div class="adm-field">
                                <label>Claim Hashtags</label>
                                <input name="claim_hashtags" value="{{ $settings['claim_hashtags'] ?? '' }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-ice btn-sm">Simpan Pengaturan</button>
                    </form>
                </section>

                <!-- 3. EVENTS -->
                <section class="panel adm-card">
                    <h2>3. Current Events Carousel</h2>
                    <div class="adm-list">
                        @foreach($events as $event)
                            <div class="adm-item">
                                <div class="adm-item-info">
                                    <img src="{{ $event->image_path }}" alt="">
                                    <div>
                                        <strong>{{ $event->title }}</strong>
                                        <div class="adm-item-meta">Kategori: {{ $event->category_label }}</div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="adm-row">
                            <div class="adm-field">
                                <label>Judul Event</label>
                                <input name="title" placeholder="Contoh: Jackpot 21 Gems" required>
                            </div>
                            <div class="adm-field">
                                <label>Kategori Tab</label>
                                <input name="category_label" placeholder="Contoh: Jackpot BJ" required>
                            </div>
                            <div class="adm-field">
                                <label>Upload Poster (Opsional)</label>
                                <input type="file" name="image" accept="image/*">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-ice btn-sm">+ Tambah Event</button>
                    </form>
                </section>

                <!-- 4. GAME RULES -->
                <section class="panel adm-card">
                    <h2>4. Game Rules</h2>
                    <div class="adm-list">
                        @foreach($rules as $rule)
                            <div class="adm-item">
                                <div>
                                    <strong>[{{ $rule->game_badge }}] {{ $rule->label_en }} / {{ $rule->label_id }}</strong>
                                    <div class="adm-item-meta">Outcome: {{ $rule->outcome_en }} ({{ $rule->outcome_type }})</div>
                                </div>
                                <form method="POST" action="{{ route('admin.rules.destroy', $rule) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <form method="POST" action="{{ route('admin.rules.store') }}">
                        @csrf
                        <div class="adm-row">
                            <div class="adm-field">
                                <label>Nama Game</label>
                                <input name="game_name" value="BEJE CANE" required>
                            </div>
                            <div class="adm-field">
                                <label>Badge</label>
                                <input name="game_badge" value="BEJE" required>
                            </div>
                            <div class="adm-field">
                                <label>Icon</label>
                                <input name="game_icon" value="♠">
                            </div>
                            <div class="adm-field">
                                <label>Tipe Badge</label>
                                <select name="outcome_type">
                                    <option value="danger">Merah (Penalty)</option>
                                    <option value="info">Biru (Info)</option>
                                    <option value="pos">Hijau (Positif)</option>
                                </select>
                            </div>
                        </div>
                        <div class="adm-row">
                            <div class="adm-field">
                                <label>Aturan (EN)</label>
                                <input name="label_en" placeholder="Disconnect 3min" required>
                            </div>
                            <div class="adm-field">
                                <label>Aturan (ID)</label>
                                <input name="label_id" placeholder="DC 3 Menit" required>
                            </div>
                            <div class="adm-field">
                                <label>Hasil (EN)</label>
                                <input name="outcome_en" placeholder="Auto Lose" required>
                            </div>
                            <div class="adm-field">
                                <label>Hasil (ID)</label>
                                <input name="outcome_id" placeholder="Otomatis Kalah" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-ice btn-sm">+ Tambah Aturan</button>
                    </form>
                </section>

                <!-- 5. PARTNERS & SELLERS -->
                <section class="panel adm-card">
                    <h2>5. Partner Teams</h2>
                    <div class="adm-list">
                        @foreach($partners as $partner)
                            <div class="adm-item">
                                <div>
                                    <strong>{{ $partner->name_prefix }}{{ $partner->name_suffix }}</strong>
                                    <div class="adm-item-meta">{{ $partner->chip_text }} • {{ $partner->url }}</div>
                                </div>
                                <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <form method="POST" action="{{ route('admin.partners.store') }}">
                        @csrf
                        <div class="adm-row">
                            <div class="adm-field"><label>Prefix</label><input name="name_prefix" value="TEAM" required></div>
                            <div class="adm-field"><label>Suffix</label><input name="name_suffix" placeholder="PRO" required></div>
                            <div class="adm-field"><label>Chip Info</label><input name="chip_text" placeholder="BJ MIN 10DL [5% TAX]" required></div>
                            <div class="adm-field">
                                <label>Tema Kartu</label>
                                <select name="theme">
                                    <option value="wan">Merah (WAN)</option>
                                    <option value="sena">Pink (SENA)</option>
                                    <option value="htw">Emas (HTW)</option>
                                    <option value="sef">Biru Es (SEF)</option>
                                </select>
                            </div>
                        </div>
                        <div class="adm-row">
                            <div class="adm-field"><label>Website URL</label><input name="url" placeholder="https://..." required></div>
                            <div class="adm-field"><label>Live World API URL (Opsional)</label><input name="world_api_url" placeholder="https://.../api/world/name"></div>
                            <div class="adm-field"><label>Fallback World</label><input name="fallback_world" placeholder="WORLD1"></div>
                        </div>
                        <button type="submit" class="btn btn-ice btn-sm">+ Tambah Partner</button>
                    </form>
                </section>

                <section class="panel adm-card">
                    <h2>6. Trusted BGL Sellers</h2>
                    <div class="adm-list">
                        @foreach($sellers as $seller)
                            <div class="adm-item">
                                <div>
                                    <strong>{{ $seller->name }} ({{ $seller->badge_label }})</strong>
                                    <div class="adm-item-meta">{{ $seller->domain }} • {{ $seller->url }}</div>
                                </div>
                                <form method="POST" action="{{ route('admin.sellers.destroy', $seller) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <form method="POST" action="{{ route('admin.sellers.store') }}">
                        @csrf
                        <div class="adm-row">
                            <div class="adm-field"><label>Nama Seller</label><input name="name" placeholder="Kucai BGL" required></div>
                            <div class="adm-field"><label>Domain / Label</label><input name="domain" placeholder="KUCAIBGL.COM" required></div>
                            <div class="adm-field"><label>Badge</label><input name="badge_label" value="SELLER 3" required></div>
                            <div class="adm-field"><label>URL / WhatsApp</label><input name="url" placeholder="https://..." required></div>
                        </div>
                        <button type="submit" class="btn btn-ice btn-sm">+ Tambah Seller</button>
                    </form>
                </section>
            </div>
        </div>
    </main>
</body>

</html>
