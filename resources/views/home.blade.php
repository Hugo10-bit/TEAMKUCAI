<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="{{ $brandName }} — Platform terpercaya komunitas Growtopia BEJE CANE, QQ &amp; CSN dengan Live World real-time, event hadiah spesial, aturan permainan adil, dan layanan aktif 24/7.">
    <meta name="keywords" content="{{ $brandName }}, TEAMKUCAI, teamkucai.com, Team Kucai, BEJE CANE, Blackjack Growtopia, QQ, CSN, Live World Growtopia, Kucai Growtopia">
    <meta name="author" content="{{ $brandName }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <link rel="canonical" href="https://teamkucai.com/">
    @if(env('GOOGLE_SITE_VERIFICATION'))
    <meta name="google-site-verification" content="{{ env('GOOGLE_SITE_VERIFICATION') }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:title" content="{{ $brandName }}">
    <meta property="og:description" content="{{ $brandName }} — Platform terpercaya komunitas Growtopia BEJE CANE, QQ &amp; CSN dengan Live World real-time, event hadiah spesial, dan aturan permainan adil.">
    <meta property="og:url" content="https://teamkucai.com/">
    <meta property="og:image" content="https://teamkucai.com/images/teamkucai-logo.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $brandName }}">
    <meta name="twitter:description" content="{{ $brandName }} — Platform terpercaya komunitas Growtopia BEJE CANE, QQ &amp; CSN dengan Live World real-time &amp; event spesial.">
    <meta name="twitter:image" content="https://teamkucai.com/images/teamkucai-logo.jpg">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2b1000">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/teamkucai-logo.jpg') }}">
    <link rel="icon" type="image/jpeg" sizes="512x512" href="{{ asset('images/teamkucai-logo.jpg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/teamkucai-logo.jpg') }}">
    <title>{{ $brandName }}</title>

    @php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    'name' => $brandName,
                    'alternateName' => ['TEAMKUCAI', 'Team Kucai', 'teamkucai.com'],
                    'url' => 'https://teamkucai.com/',
                ],
                [
                    '@type' => 'Organization',
                    'name' => $brandName,
                    'url' => 'https://teamkucai.com/',
                    'logo' => 'https://teamkucai.com/images/teamkucai-logo.jpg',
                    'sameAs' => array_values(array_filter([
                        $settings['whatsapp_url'] ?? null,
                        $settings['tiktok_url'] ?? null,
                    ])),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=Russo+One&family=Silkscreen&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/teamkucai.css') }}">
</head>

<body>
    <!-- SVG sprite: ice cube, diamond lock, pixel pillar -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <defs>
            <symbol id="i-cube" viewBox="0 0 100 100">
                <!-- Golden-Yellow Diamond Lock -->
                <polygon points="24,16 76,16 94,40 6,40" fill="rgba(255,244,168,.88)" />
                <polygon points="6,40 94,40 50,90" fill="rgba(245,168,12,.82)" />
                <!-- Inner crystal facets -->
                <polygon points="24,16 38,40 50,16" fill="rgba(255,255,230,.55)" />
                <polygon points="50,16 62,40 76,16" fill="rgba(255,220,75,.45)" />
                <polygon points="38,40 62,40 50,90" fill="rgba(255,205,40,.52)" />
                <polygon points="6,40 38,40 50,90" fill="rgba(218,118,0,.42)" />
                <polygon points="62,40 94,40 50,90" fill="rgba(195,92,0,.48)" />
                <path d="M24 16 L38 40 L50 16 L62 40 L76 16 M38 40 L50 90 L62 40 M6 40 H94" stroke="rgba(255,252,220,.75)" stroke-width="1.6" fill="none" />
                <polygon points="24,16 76,16 94,40 50,90 6,40" fill="none" stroke="#fff4b8" stroke-width="2.6" stroke-linejoin="round" />
                <!-- Keyhole -->
                <circle cx="50" cy="49" r="7.5" fill="#5c2100" stroke="#ffe066" stroke-width="1.4" />
                <rect x="46.2" y="53" width="7.6" height="15" rx="2.2" fill="#5c2100" stroke="#ffe066" stroke-width="1.2" />
                <!-- Specular highlight -->
                <circle cx="31" cy="27" r="3" fill="#ffffff" opacity=".95" />
            </symbol>
            <symbol id="i-bolt" viewBox="0 0 24 24">
                <polygon points="13.5,1.5 4.5,13.5 11.2,13.5 9.8,22.5 19.5,10.2 12.8,10.2" fill="#ffd43b" stroke="#fff8d6" stroke-width="1.2" stroke-linejoin="round" />
            </symbol>
            <symbol id="i-dlock" viewBox="0 0 24 24">
                <polygon points="6,3 18,3 22.5,9 1.5,9" fill="#fff0a6" />
                <polygon points="1.5,9 22.5,9 12,22.5" fill="#f59e0b" />
                <path d="M6 3 L9 9 L12 3 L15 9 L18 3 M9 9 L12 22.5 L15 9" stroke="rgba(255,255,255,.7)" stroke-width=".8" fill="none" />
                <polygon points="6,3 18,3 22.5,9 12,22.5 1.5,9" fill="none" stroke="#fff8d6" stroke-width="1.1" stroke-linejoin="round" />
                <circle cx="12" cy="11.6" r="2" fill="#5c2100" />
                <rect x="11.15" y="12.4" width="1.7" height="4" rx=".5" fill="#5c2100" />
            </symbol>
            <symbol id="i-pillar" viewBox="0 0 32 58">
                <rect x="7" y="0" width="6" height="11" fill="#ffd43b" />
                <rect x="8" y="0" width="4" height="10" fill="#e86a00" />
                <rect x="19" y="0" width="6" height="11" fill="#ffd43b" />
                <rect x="20" y="0" width="4" height="10" fill="#e86a00" />
                <rect x="11" y="8" width="10" height="3" fill="#ffd43b" />
                <rect x="14" y="9" width="4" height="2" fill="#6e2900" />
                <rect x="15" y="10" width="2" height="1" fill="#fff1a6" />
                <rect x="13" y="11" width="6" height="2" fill="#ffd43b" />
                <rect x="8" y="13" width="16" height="2" fill="#ffd43b" />
                <rect x="10" y="15" width="12" height="2" fill="#ffb627" />
                <rect x="11" y="17" width="10" height="2" fill="#ffb627" />
                <rect x="10" y="19" width="4" height="2" fill="#e06a00" />
                <rect x="18" y="19" width="4" height="2" fill="#e06a00" />
                <rect x="9" y="21" width="3" height="1" fill="#6e2900" />
                <rect x="20" y="21" width="3" height="1" fill="#6e2900" />
                <rect x="15" y="14" width="2" height="2" fill="#fffbeb" />
                <rect x="8" y="13" width="16" height="1" fill="#fff4bd" />
                <rect x="0" y="23" width="32" height="4" fill="#ffd86b" />
                <rect x="0" y="23" width="32" height="1" fill="#fff6cc" />
                <rect x="0" y="27" width="32" height="2" fill="#c95a00" />
                <rect x="3" y="29" width="26" height="19" fill="#eb820e" />
                <rect x="3" y="29" width="4" height="19" fill="#ffd452" />
                <rect x="25" y="29" width="4" height="19" fill="#a84400" />
                <rect x="2" y="32" width="28" height="3" fill="#ffb627" />
                <rect x="2" y="32" width="28" height="1" fill="#ffe799" />
                <rect x="8" y="37" width="4" height="9" fill="#5c2100" />
                <rect x="14" y="37" width="4" height="9" fill="#5c2100" />
                <rect x="20" y="37" width="4" height="9" fill="#5c2100" />
                <rect x="8" y="37" width="1" height="9" fill="#ffb627" />
                <rect x="14" y="37" width="1" height="9" fill="#ffb627" />
                <rect x="20" y="37" width="1" height="9" fill="#ffb627" />
                <rect x="0" y="48" width="32" height="4" fill="#ffd86b" />
                <rect x="0" y="48" width="32" height="1" fill="#fff6cc" />
                <rect x="0" y="52" width="32" height="6" fill="#c95a00" />
                <rect x="0" y="56" width="32" height="2" fill="#6e2900" />
            </symbol>
        </defs>
    </svg>

    <!-- Ambient background -->
    <div class="sky" aria-hidden="true">
        <div class="stars s1"></div>
        <div class="stars s2"></div>
        <div class="beams"></div>
        <svg class="cube c1"><use href="#i-cube" /></svg>
        <svg class="cube c2"><use href="#i-cube" /></svg>
        <svg class="cube c3"><use href="#i-cube" /></svg>
        <svg class="cube c4"><use href="#i-cube" /></svg>
        <svg class="cube c5"><use href="#i-cube" /></svg>
        <svg class="cube c6"><use href="#i-cube" /></svg>
        <div class="floor"></div>
    </div>

    <nav class="navbar" id="navbar">
        <a href="#hero" class="nav-logo" aria-label="{{ $brandName }} home">
            <img src="{{ asset('images/teamkucai-logo.jpg') }}" alt="" class="nav-logo-img">
            <span>{{ $settings['brand_prefix'] ?? 'TEAM' }}<b>{{ $settings['brand_suffix'] ?? 'KUCAI' }}</b></span>
        </a>
        <ul class="nav-links" id="nav-links">
            <li><a href="#hero" data-i18n="nav-home">Home</a></li>
            <li><a href="#events" data-i18n="nav-events">Events</a></li>
            <li><a href="#rules" data-i18n="nav-rules">Rules</a></li>
            <li><a href="#socials" data-i18n="nav-socials">Socials</a></li>
        </ul>
        <div class="nav-actions">
            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-login-btn" id="nav-login-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <span>ADMIN</span>
                </a>
            @elseif(auth()->check())
                <button type="button" class="nav-login-btn" id="nav-login-btn" data-open-chat="private">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <span data-i18n="nav-account">Account</span>
                </button>
            @else
                <button type="button" class="nav-login-btn" id="nav-login-btn" data-open-chat="private">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                    <span data-i18n="nav-login">Login</span>
                </button>
            @endif
            <button class="lang-toggle" id="lang-toggle" type="button" aria-label="Toggle language">
                <span class="lang-text">EN</span>
            </button>
            <button class="nav-toggle" id="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <main>
        <!-- HERO SECTION -->
        <section class="hero" id="hero">
            <div class="hero-badges">
                <div class="hero-badge">
                    <span class="dot {{ ($settings['is_active'] ?? '1') === '1' ? '' : 'offline' }}"></span>
                    <span data-i18n="{{ ($settings['is_active'] ?? '1') === '1' ? 'hero-active' : 'hero-offline' }}">
                        {{ ($settings['is_active'] ?? '1') === '1' ? 'Active Now' : 'Maintenance' }}
                    </span>
                </div>
            </div>

            <h1 class="hero-title" aria-label="{{ $brandName }}">
                <span class="metal-wrap metal-sm" data-text="{{ $settings['brand_prefix'] ?? 'TEAM' }}"><span class="metal">{{ $settings['brand_prefix'] ?? 'TEAM' }}</span></span>
                <span class="metal-wrap metal-lg" data-text="{{ $settings['brand_suffix'] ?? 'KUCAI' }}"><span class="metal">{{ $settings['brand_suffix'] ?? 'KUCAI' }}</span></span>
            </h1>
            <p class="hero-sub" data-i18n="hero-sub">Since {{ $settings['since_year'] ?? '2025' }}.</p>

            <div class="world-block">
                <div class="world-label">
                    <span class="tile" data-i18n="world-label">CURRENT WORLD</span>
                </div>

                <div class="world-stage">
                    <svg class="pillar pillar-l" aria-hidden="true"><use href="#i-pillar" /></svg>

                    <div class="world-panel" id="world-display">
                        <div class="world-name" id="world-name">{{ strtoupper($settings['world_name'] ?? 'KUCAIGOW1') }}</div>
                        <div class="world-meta">
                            <span class="world-updated" id="world-updated" data-timestamp="{{ $settings['world_updated_at'] ?? now()->timestamp }}"></span>
                        </div>
                        <div class="world-actions">
                            <div class="players-chip" id="world-players">
                                <span class="live-pip"></span>
                                <span id="player-count">{{ $settings['players_online'] ?? '0' }}</span>
                                <span data-i18n="players-online">Players Online</span>
                            </div>
                            <button class="btn btn-ice copy-btn" id="copy-world-btn" type="button" aria-label="Copy world name to clipboard">
                                <span class="copy-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" />
                                        <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" />
                                    </svg>
                                </span>
                                <span class="copy-label" data-i18n="copy-label">Copy World Name</span>
                            </button>
                        </div>

                        @if(auth()->check() && auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('admin.world.update') }}"
                              class="inline-world-form"
                              data-confirm-title="Konfirmasi Update World"
                              data-confirm="Simpan perubahan nama world dan jumlah player sekarang?"
                              data-confirm-ok="Ya, Simpan">
                            @csrf
                            <input type="hidden" name="is_active" value="{{ ($settings['is_active'] ?? '1') === '1' ? '1' : '0' }}">
                            <input type="text" name="world_name" value="{{ strtoupper($settings['world_name'] ?? 'KUCAIGOW1') }}" aria-label="Edit World Name" required>
                            <input type="number" name="players_online" min="0" value="{{ $settings['players_online'] ?? '21' }}" aria-label="Edit Players Online" required>
                            <button type="submit" class="btn btn-gold" style="min-height: 40px; padding: 0 16px; font-size: 0.82rem;">Simpan World</button>
                        </form>
                        @endif
                    </div>

                    <svg class="pillar pillar-r" aria-hidden="true"><use href="#i-pillar" /></svg>
                </div>

                <p class="terms-line">
                    @foreach($terms as $index => $term)
                        <span>{{ trim($term) }}</span>
                        @if(!$loop->last)
                            <svg class="ico" aria-hidden="true"><use href="#i-bolt" /></svg>
                        @endif
                    @endforeach
                </p>
            </div>

            <div class="hero-cta">
                <a href="#rules" class="btn btn-gold" data-i18n="btn-rules">View Rules</a>
                @if(!empty($settings['whatsapp_url']))
                    <a href="{{ $settings['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">WhatsApp Channel</a>
                @endif
            </div>
        </section>

        <!-- EVENTS SECTION -->
        @if($events->isNotEmpty())
        <section class="section" id="events">
            <div class="container">
                <header class="section-head reveal">
                    <span class="tile tile-event" data-i18n="events-badge">SPECIAL EVENT</span>
                    <h2 data-i18n="events-title">Current Events</h2>
                    <p data-i18n="events-desc">Join our latest events and win big rewards!</p>
                </header>

                <div class="panel event-card ts-events reveal" id="events-carousel">
                    <div class="events-progress" aria-hidden="true"></div>
                    <div class="events-track" id="events-track">
                        @foreach($events as $idx => $event)
                            <div class="event-slide {{ $idx === 0 ? 'active' : '' }}" data-game="{{ $event->category }}">
                                <img src="{{ $event->image_path }}" alt="{{ $event->title }}" class="event-img">
                            </div>
                        @endforeach
                    </div>
                    <div class="events-controls">
                        <div class="events-tabs">
                            <button class="event-tab active" type="button" data-filter="all" data-i18n="events-all">All</button>
                            @foreach($eventCategories as $catSlug => $catLabel)
                                <button class="event-tab" type="button" data-filter="{{ $catSlug }}">{{ $catLabel }}</button>
                            @endforeach
                        </div>
                        <div class="events-nav">
                            <div class="events-counter">
                                <span id="event-current">01</span> / <span id="event-total">{{ str_pad($events->count(), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="events-nav-buttons">
                                <button class="event-nav-btn" type="button" id="event-prev" aria-label="Previous event">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                                </button>
                                <button class="event-nav-btn event-pause-btn" type="button" id="event-pause" aria-label="Pause autoplay">
                                    <svg viewBox="0 0 24 24" fill="currentColor" class="pause-icon"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                                    <svg viewBox="0 0 24 24" fill="currentColor" class="play-icon" style="display:none"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                </button>
                                <button class="event-nav-btn" type="button" id="event-next" aria-label="Next event">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="event-claim-wrap">
                        <button class="btn btn-ice claim-btn" id="btn-claim-info" type="button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            <span data-i18n="btn-claim-info">How to claim your event winnings?</span>
                        </button>

                        <div id="claim-info-content" class="claim-box">
                            <div class="event-info" data-i18n="event-info"></div>
                            <ol>
                                <li data-i18n="cstep-1"></li>
                                <li data-i18n="cstep-2"></li>
                                <li data-i18n="cstep-3"></li>
                                <li data-i18n="cstep-4"></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        <!-- GAME RULES SECTION -->
        <section class="section" id="rules">
            <div class="container">
                <header class="section-head reveal">
                    <span class="tile" data-i18n="rules-overline">Fair Play</span>
                    <h2 data-i18n="rules-title">Game Rules</h2>
                    <p data-i18n="rules-desc">Clear, transparent rules to ensure every game is fair for all players.</p>
                </header>

                <div class="rules-grid">
                    @foreach($groupedRules as $gameName => $rules)
                        @php $firstRule = $rules->first(); @endphp
                        <article class="panel rule-card reveal">
                            <div class="rule-head">
                                <div class="rule-icon">{{ $firstRule->game_icon }}</div>
                                <h3>{{ $gameName }}</h3>
                                <span class="tile tile-sm">{{ $firstRule->game_badge }}</span>
                            </div>
                            <ul class="rule-list">
                                @foreach($rules as $rule)
                                    <li>
                                        <span data-en="{{ $rule->label_en }}" data-id="{{ $rule->label_id }}">{{ $rule->label_en }}</span>
                                        <span class="rr {{ $rule->outcome_type === 'info' ? 'info' : ($rule->outcome_type === 'pos' ? 'pos' : '') }}"
                                              data-en="{{ $rule->outcome_en }}" data-id="{{ $rule->outcome_id }}">
                                            {{ $rule->outcome_en }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SOCIALS SECTION -->
        <section class="section" id="socials">
            <div class="container">
                @if(!empty($settings['whatsapp_url']))
                <a href="{{ $settings['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="panel yt-card reveal">
                    <div class="yt-logo wa">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.81 11.81 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.88 11.88 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.82 11.82 0 0 0-3.48-8.413Z" />
                        </svg>
                    </div>
                    <div class="yt-body">
                        <h3 data-i18n="wa-title">Join our WhatsApp Channel</h3>
                    </div>
                    <span class="btn btn-whatsapp" data-i18n="wa-btn">Join Channel</span>
                </a>
                @endif

                @if(!empty($settings['tiktok_url']))
                <a href="{{ $settings['tiktok_url'] }}" target="_blank" rel="noopener noreferrer" class="panel yt-card reveal">
                    <div class="yt-logo tt">
                        <svg viewBox="0 0 24 24" fill="#fff">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 15.68a6.34 6.34 0 0 0 6.27 6.36 6.33 6.33 0 0 0 6.25-6.36V7.91a8.3 8.3 0 0 0 3.12 1.34V5.84a5.21 5.21 0 0 1-1.05-.15z" />
                        </svg>
                    </div>
                    <div class="yt-body">
                        <h3>Follow {{ $settings['tiktok_handle'] ?? '@teamkucai.official' }}</h3>
                    </div>
                    <span class="btn btn-tt" data-i18n="tt-btn">Follow</span>
                </a>
                @endif

                @if(!empty($settings['wa_group_url']))
                <a href="{{ $settings['wa_group_url'] }}" target="_blank" rel="noopener noreferrer" class="panel yt-card reveal">
                    <div class="yt-logo wa">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.81 11.81 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.88 11.88 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.82 11.82 0 0 0-3.48-8.413Z" />
                        </svg>
                    </div>
                    <div class="yt-body">
                        <h3 data-i18n="wa-group-title">Join GRUP WA KUCAI</h3>
                    </div>
                    <span class="btn btn-whatsapp" data-i18n="wa-group-btn">Join Group</span>
                </a>
                @endif
            </div>
        </section>
    </main>

    <footer class="footer" id="footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <img src="{{ asset('images/teamkucai-logo.jpg') }}" alt="{{ $brandName }} Logo" class="footer-logo">
                <div>
                    <div class="footer-name">{{ $settings['brand_prefix'] ?? 'TEAM' }}<b>{{ $settings['brand_suffix'] ?? 'KUCAI' }}</b></div>
                    <div class="footer-tagline" data-i18n="footer-tagline">Since {{ $settings['since_year'] ?? '2025' }}</div>
                </div>
            </div>
            <div class="footer-disclaimer">
                <div class="footer-label">DISCLAIMER</div>
                <p data-i18n="footer-disclaimer">{{ $settings['footer_disclaimer_en'] ?? '' }}</p>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ $settings['since_year'] ?? '2025' }}–{{ date('Y') }} {{ $brandName }}. <span data-i18n="footer-rights">All Rights Reserved.</span></p>
                <p class="footer-legal" data-i18n="footer-legal"></p>
            </div>
        </div>
    </footer>

    <!-- Smooth Slide-Over Account / Auth Drawer -->
    <div class="chat-backdrop" id="chat-backdrop"></div>
    <aside class="chat-drawer" id="chat-drawer" aria-hidden="true">
        <div class="chat-drawer-head">
            <span class="live-pip"></span>
            <div>
                <div class="chat-drawer-title" id="chat-drawer-title">AKUN {{ $brandName }}</div>
                <div class="chat-drawer-sub">Member &amp; Admin</div>
            </div>
            <button type="button" class="chat-close" id="chat-close" aria-label="Tutup">✕</button>
        </div>

        <div class="chat-drawer-body">
            <!-- Guest Auth View -->
            <div class="chat-auth-wrap" id="chat-auth-view">
                <div class="chat-lock-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                <h3>Masuk ke {{ $brandName }}</h3>
                <p class="chat-auth-desc">Masuk atau buat akun gratis menggunakan nomor WhatsApp kamu untuk mengakses layanan member {{ $brandName }}.</p>

                <div class="chat-seg" id="chat-seg" data-mode="login">
                    <span class="chat-seg-indicator" aria-hidden="true"></span>
                    <button type="button" class="chat-seg-btn active" data-auth-tab="login">MASUK</button>
                    <button type="button" class="chat-seg-btn" data-auth-tab="register">DAFTAR</button>
                </div>

                <div class="chat-error" id="chat-auth-error"></div>

                <!-- Form MASUK -->
                <form class="chat-form" id="chat-login-form">
                    <div class="chat-field">
                        <label for="chat-login-wa">Nomor WhatsApp</label>
                        <input id="chat-login-wa" type="text" name="whatsapp" placeholder="0812..." required autocomplete="username">
                    </div>
                    <div class="chat-field">
                        <label for="chat-login-pw">Kata sandi</label>
                        <input id="chat-login-pw" type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-ice" style="width:100%;">MASUK</button>
                    <p class="chat-foot-note" style="text-align:left; margin-top:12px;">
                        <a href="{{ $settings['whatsapp_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" style="color:var(--ice-200);">Lupa kata sandi?</a>
                    </p>
                </form>

                <!-- Form DAFTAR -->
                <form class="chat-form" id="chat-register-form" style="display:none;">
                    <div class="chat-field">
                        <label for="chat-reg-wa">Nomor WhatsApp</label>
                        <input id="chat-reg-wa" type="text" name="whatsapp" placeholder="0812..." required>
                        <p class="chat-hint">contoh 0812 3456 7890 atau +60 12 345 6789</p>
                    </div>
                    <div class="chat-field">
                        <label for="chat-reg-pw">Buat kata sandi</label>
                        <input id="chat-reg-pw" type="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-ice" style="width:100%;">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884Z"/>
                        </svg>
                        <span>LANJUT</span>
                    </button>
                    <p class="chat-foot-note">Satu akun per nomor WhatsApp. Data kamu dijaga aman oleh {{ $brandName }}.</p>
                </form>
            </div>

            <!-- Logged-in Chat Room -->
            <div class="chat-room" id="chat-room-view" style="display:none;">
                <div class="chat-user-bar">
                    <span id="chat-user-label" style="font-weight:700; color:var(--ice-50);"></span>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <a href="{{ route('admin.dashboard') }}" id="chat-admin-link" style="display:none; color:var(--gold); font-weight:700; font-size:0.78rem;">Admin Panel</a>
                        <button type="button" id="chat-logout-btn" style="color:#ffd6dc; font-weight:700; font-size:0.78rem;">Keluar</button>
                    </div>
                </div>
                <div class="chat-messages" id="chat-messages">
                    <div class="chat-empty">Belum ada pesan. Mulai percakapan sekarang!</div>
                </div>
                <form class="chat-send-form" id="chat-send-form">
                    <input type="text" id="chat-msg-input" placeholder="Tulis pesan..." maxlength="500" required autocomplete="off">
                    <button type="submit" class="btn btn-gold" style="min-height:44px; padding:0 16px; font-size:0.82rem;">Kirim</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="toast" id="toast" role="status" aria-live="polite" data-flash="{{ session('status') }}">
        <span class="ti">✓</span>
        <span class="toast-msg"></span>
    </div>

    <script type="application/json" id="tk-config">@json($frontendConfig)</script>
    <script src="{{ asset('js/confirm-modal.js') }}" defer></script>
    <script src="{{ asset('js/teamkucai.js') }}" defer></script>
</body>

</html>
