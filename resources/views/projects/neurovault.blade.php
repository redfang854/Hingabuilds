<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>NeuroVault — Brian Hinga</title>
        <meta name="description" content="NeuroVault: an independent project rebuilding a legacy-style CodeIgniter 3 point-of-sale as a Laravel 13 REST API with a React 18 and TypeScript frontend.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Brian Hinga Njoroge">
        <meta property="og:title" content="NeuroVault — Brian Hinga">
        <meta property="og:description" content="NeuroVault: an independent project rebuilding a legacy-style CodeIgniter 3 point-of-sale as a Laravel 13 REST API with a React 18 and TypeScript frontend.">
        <meta property="og:image" content="https://sudo-hinga.hingabayo.workers.dev/images/profile.webp">
        <meta name="twitter:card" content="summary">
        <meta name="theme-color" content="#1f1f1f">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:500,600,700|inter:400,500,600|jetbrains-mono:400,500" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[var(--color-bg)] text-white antialiased">

        <div class="fixed inset-0 wallpaper-layer pointer-events-none z-0" style="background-image: url('{{ asset('images/doodle-wallpaper.webp') }}');"></div>
        <div class="fixed inset-0 grain-overlay pointer-events-none z-0"></div>
        <div class="fixed top-0 left-1/2 -translate-x-1/2 w-[900px] h-[600px] pointer-events-none z-0"
             style="background: radial-gradient(ellipse at center, rgba(70,116,52,0.06), transparent 70%);"></div>

        <div class="relative z-10">

            <header class="fixed top-0 inset-x-0 z-50 glass-nav">
                <nav class="w-full px-6 sm:px-10 h-16 flex items-center justify-between">
                    <a href="{{ url('/') }}" class="font-mono text-sm text-white/90 tracking-tight">
                        <img src="{{ asset('images/bh-logo.svg') }}" alt="Brian Hinga" width="40" height="48" class="h-12 w-auto">
                    </a>
                    <div class="flex items-center gap-6 font-mono text-[13px]">
                        <a href="{{ url('/#projects') }}" class="font-mono text-[13px] text-white/60 hover:text-white transition-colors">&larr; all projects</a>
                        <a href="{{ url('/#contact') }}" class="text-white/70 hover:text-white transition-colors">contact</a>
                    </div>
                </nav>
            </header>

            <article class="max-w-[1600px] mx-auto px-6 pt-32 pb-24">

                <div class="flex items-center gap-3 mb-6">
                    <span class="font-mono text-[13px] px-2.5 py-1 rounded-full" style="background: rgba(70,116,52,0.18); color: var(--color-leaf-text);">in progress</span>
                    <span class="font-mono text-[13px] text-white/60">independent project &middot; started June 2026</span>
                </div>

                <h1 class="font-display font-semibold text-4xl sm:text-5xl mb-6 text-balance">NeuroVault</h1>
                <p class="text-xl text-white/75 leading-relaxed max-w-2xl mb-10 text-balance">
                    My own full-stack rebuild of a legacy CodeIgniter 3 point-of-sale, as a Laravel 13 REST API
                    with a React 18 and TypeScript frontend. Built to learn what that system looks like when its
                    problems are designed out rather than patched.
                </p>

                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach (['Laravel 13', 'React 18', 'TypeScript', 'Sanctum', 'Spatie RBAC', 'MySQL', 'Zustand'] as $tag)
                        <span class="font-mono text-[13px] px-2.5 py-1 rounded border text-white/65" style="border-color: rgba(255,255,255,0.12);">{{ $tag }}</span>
                    @endforeach
                </div>

                <div class="flex items-center gap-2 mb-10 font-mono text-[13px] text-white/60">
                    <span class="inline-block w-1.5 h-1.5 rounded-full" style="background: var(--color-tangerine); box-shadow: 0 0 6px var(--color-tangerine);" aria-hidden="true"></span>
                    <span class="font-bold">Runs locally; not deployed yet.</span>
                </div>

                {{-- Status: built vs not yet --}}
                <nav aria-label="On this page" class="mb-12 font-mono text-[13px] flex flex-wrap gap-x-5 gap-y-2 text-white/70">
                    <a href="#what-is-built-and-what-is-not" class="underline underline-offset-4 decoration-white/30 hover:text-white">what is built, and what is not</a>
                    <a href="#the-problem" class="underline underline-offset-4 decoration-white/30 hover:text-white">the problem</a>
                    <a href="#architecture" class="underline underline-offset-4 decoration-white/30 hover:text-white">architecture</a>
                    <a href="#technical-challenges" class="underline underline-offset-4 decoration-white/30 hover:text-white">technical challenges</a>
                    <a href="#evidence" class="underline underline-offset-4 decoration-white/30 hover:text-white">evidence</a>
                    <a href="#performance" class="underline underline-offset-4 decoration-white/30 hover:text-white">performance</a>
                    <a href="#frontend" class="underline underline-offset-4 decoration-white/30 hover:text-white">frontend</a>
                    <a href="#screenshots" class="underline underline-offset-4 decoration-white/30 hover:text-white">screenshots</a>
                </nav>

                <section id="what-is-built-and-what-is-not" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// what is built, and what is not</div>
                    <div class="grid md:grid-cols-2 gap-6 max-w-4xl">
                        <div class="glass-card rounded-xl p-5">
                            <div class="font-mono text-[13px] text-[var(--color-leaf-text)] mb-3">implemented and tested locally</div>
                            <ul class="space-y-2 text-white/75 text-[15px] leading-relaxed">
                                <li>REST API: about 230 routes, token auth and role-based access</li>
                                <li>POS terminal, split-tender payments, e-vouchers, receipts, metrics dashboard</li>
                                <li>450 automated tests across 36 test files, run against a separate database</li>
                            </ul>
                        </div>
                        <div class="glass-card rounded-xl p-5">
                            <div class="font-mono text-[13px] text-[var(--color-tangerine)] mb-3">not done yet</div>
                            <ul class="space-y-2 text-white/75 text-[15px] leading-relaxed">
                                <li>Deployment (planned: hosted API and frontend, hosted MySQL)</li>
                                <li>Benchmarked before and after timings, so no speed claims are made on this page</li>
                                <li>Use by real shop staff: it has not run a real shop</li>
                            </ul>
                        </div>
                    </div>
                </section>

                {{-- Why rebuild --}}
                <section id="the-problem" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// the problem</div>
                    <p class="text-white/75 leading-relaxed max-w-4xl">
                        The point-of-sale I work on at Terra Softworks runs on CodeIgniter 3. It works, but it
                        started with no automated tests and a codebase where adding a feature safely is slow.
                        NeuroVault is my independent answer to &ldquo;what would this look like on a modern stack?&rdquo;
                        It is not a company project and does not replace the live system. It models the same
                        domain: books, stock across warehouses, sales, payments, e-vouchers and reports.
                    </p>
                    <p class="text-white/55 text-sm leading-relaxed max-w-4xl mt-4">
                        Separately, I have written a V2 architecture proposal for the live systems; see the
                        <a href="{{ route('projects.half-priced-books.show', ['slug' => 'v2-architecture']) }}" class="underline underline-offset-4" style="color: var(--color-tangerine);">Half Priced Books write-up</a>.
                    </p>
                </section>

                {{-- Architecture --}}
                <section id="architecture" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// architecture</div>
                    <ul class="space-y-4 text-white/70 leading-relaxed">
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">71 Eloquent models and about 230 API routes</span> mapping the
                            full legacy schema. Authentication is token-based (Sanctum) and authorization is
                            role-based (Spatie Permissions: admin, manager, cashier).</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A standalone Books lookup service</span>, authenticated by
                            SHA-256 hashed API keys, deliberately decoupled from the core POS database as its own
                            external-facing product surface.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A controller audit methodology</span>: for each of the 17
                            controllers, describe every table it writes to and diff that against the code's insert
                            arrays. This process alone has surfaced and fixed several silent production
                            data-integrity bugs &mdash; columns being inserted that don't exist, NOT NULL columns
                            being omitted, and one controller referencing a table that was never migrated.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">An isolated test database</span> loaded at realistic scale
                            (about 80,000 products and 68,000 sales), with each test wrapped in a transaction that is
                            rolled back, and helper traits that act as a user of a given role.</span>
                        </li>
                    </ul>

                    {{-- Architecture diagram --}}
                    <figure class="mt-10 max-w-4xl">
                        <svg viewBox="0 0 880 250" role="img" aria-labelledby="nv-arch-title nv-arch-desc" class="w-full h-auto">
                            <title id="nv-arch-title">NeuroVault architecture</title>
                            <desc id="nv-arch-desc">A React and TypeScript single-page app calls a Laravel 13 REST API over HTTPS with a Sanctum token. The API checks roles with Spatie Permissions and reads and writes a MySQL database. A separate Books lookup service uses hashed API keys and its own database. Tests run against a separate MySQL test database.</desc>
                            <defs>
                                <marker id="nv-arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0L10 5L0 10z" fill="rgba(255,255,255,0.55)"/></marker>
                            </defs>
                            <g font-family="JetBrains Mono, monospace" font-size="13" fill="#fff">
                                <rect x="10" y="60" width="200" height="90" rx="10" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.3)"/>
                                <text x="110" y="95" text-anchor="middle">React 18 + TypeScript</text>
                                <text x="110" y="118" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">POS, dashboard, Zustand</text>

                                <rect x="330" y="30" width="230" height="150" rx="10" fill="rgba(245,143,32,0.10)" stroke="rgba(245,143,32,0.7)"/>
                                <text x="445" y="62" text-anchor="middle">Laravel 13 REST API</text>
                                <text x="445" y="88" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">~230 routes</text>
                                <text x="445" y="108" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">Sanctum token auth</text>
                                <text x="445" y="128" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">Spatie roles / permissions</text>
                                <text x="445" y="148" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">cached reports (60-300 s)</text>

                                <rect x="680" y="30" width="190" height="80" rx="10" fill="rgba(70,116,52,0.18)" stroke="rgba(70,116,52,0.9)"/>
                                <text x="775" y="62" text-anchor="middle">MySQL</text>
                                <text x="775" y="84" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">71 tables, FULLTEXT</text>

                                <rect x="680" y="140" width="190" height="80" rx="10" fill="rgba(255,255,255,0.04)" stroke="rgba(255,255,255,0.3)" stroke-dasharray="5 4"/>
                                <text x="775" y="172" text-anchor="middle">MySQL test DB</text>
                                <text x="775" y="194" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">450 tests, rolled back</text>

                                <rect x="330" y="200" width="230" height="40" rx="10" fill="rgba(255,255,255,0.04)" stroke="rgba(255,255,255,0.3)"/>
                                <text x="445" y="225" text-anchor="middle" font-size="12">Books lookup, hashed API keys</text>
                            </g>
                            <g stroke="rgba(255,255,255,0.55)" stroke-width="1.5" fill="none" marker-end="url(#nv-arrow)">
                                <path d="M210 105 H328"/>
                                <path d="M560 70 H678"/>
                                <path d="M560 160 H678" stroke-dasharray="5 4"/>
                            </g>
                        </svg>
                        <figcaption class="font-mono text-[13px] text-white/60 mt-3">Simplified. The Books lookup service is separate from the core POS and has its own database.</figcaption>
                    </figure>
                </section>

                {{-- Technical challenges --}}
                <section id="technical-challenges" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// technical challenges</div>
                    <ul class="space-y-4 text-white/70 leading-relaxed max-w-4xl">
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Authorization that tests can exercise.</span> Roles are seeded under the
                            API guard, but Spatie&rsquo;s role assignment checks against the default guard and fails. The test helper
                            therefore creates a throwaway authenticated user and writes the role link directly, so every role
                            scenario can be tested.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Data integrity inherited from the legacy schema.</span> The controller
                            audit (describe each table, diff against the insert arrays) found inserts into columns that do not
                            exist and required columns that were never filled. Failures that used to be swallowed now log the real
                            error.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Search over a large catalogue.</span> Product search queries FULLTEXT
                            indexes on name and author with <code class="font-mono text-sm">MATCH ... AGAINST</code> instead of a
                            leading-wildcard <code class="font-mono text-sm">LIKE</code>, which cannot use an index. I have not yet
                            benchmarked the difference, so I am not claiming one.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Expensive reports.</span> Reporting and dashboard endpoints are cached
                            for 60 to 300 seconds, trading a little freshness for far fewer heavy queries.</span>
                        </li>
                    </ul>
                </section>

                {{-- Evidence --}}
                <section id="evidence" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// evidence</div>
                    <ul class="space-y-2 text-white/70 leading-relaxed max-w-4xl">
                        <li class="flex gap-3"><span style="color: var(--color-leaf-text);">&gt;</span><span>78 commits since the first on 16 June 2026, in a private repository.</span></li>
                        <li class="flex gap-3"><span style="color: var(--color-leaf-text);">&gt;</span><span>450 PHPUnit test methods in 36 files, run against a separate test database. The repository is private; I am happy to walk through it in an interview.</span></li>
                        <li class="flex gap-3"><span style="color: var(--color-leaf-text);">&gt;</span><span>Screenshots of the working app below.</span></li>
                    </ul>
                </section>

                {{-- Performance --}}
                <section id="performance" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// performance</div>
                    <div class="glass-card rounded-xl p-6 font-mono text-sm">
                        <div class="text-white/60 mb-3">$ product search &mdash; catalogue of about 80,000 products</div>
                        <div style="color: var(--color-leaf-text);">+ MySQL FULLTEXT index on name and author, queried with MATCH ... AGAINST</div>
                        <div class="mt-4 text-white/60 mb-3">$ dashboard &amp; reporting endpoints</div>
                        <div style="color: var(--color-leaf-text);">+ response caching, 60&ndash;300s TTL</div>
                    </div>
                    <p class="text-white/65 text-sm mt-4">
                        Exact before/after timings are pending a clean benchmark run once the migration is further
                        along &mdash; will update with real numbers.
                    </p>
                </section>

                {{-- Frontend --}}
                <section id="frontend" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// frontend</div>
                    <ul class="space-y-4 text-white/70 leading-relaxed">
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A full POS terminal</span> with a register gate (warehouse
                            selection, opening cash float tracked per session), live barcode/name/ISBN search,
                            Zustand-managed cart state, suspended &amp; resumed bills, and a split-tender payment
                            modal supporting cash, M-Pesa, and e-vouchers on a single sale.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A rebuilt e-voucher system</span>: mandatory customer
                            selection, auto-computed validity windows, CODE128 barcode tickets generated with
                            JsBarcode, live camera scanning via html5-qrcode at the POS, and CID-embedded responsive
                            confirmation emails with a server-rendered PDF attachment.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">An ISBN lookup workflow</span> that checks the local
                            catalogue first and falls back to the ISBNdb external API, pulling cover art, title, and
                            author for books not yet in stock and pre-filling the add-product form on selection.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A project-wide notification system</span> &mdash; toast
                            popups plus a persistent activity log &mdash; wired through a shared mutation hook so
                            every create/update/delete across every module surfaces consistently, alongside
                            role-aware navigation that adapts the sidebar and available actions to what a given
                            staff member is permitted to do.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A single-theme design system</span> &mdash; Charcoal Navy,
                            Dusty Steel Blue, and Sandy Tan &mdash; applied consistently across a 12-tile Store
                            Metrics dashboard (day/week/month granularity, drill-down bar &amp; pie charts),
                            paginated tables with search and filters across products, sales, purchases, and
                            transfers, and printable/PDF receipts on every completed sale.</span>
                        </li>
                    </ul>
                </section>

                {{-- Screenshots --}}
                <section id="screenshots" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-6">// screenshots</div>

                    @php
                        $nvShots = [
                            ['src' => 'neurovault-6.webp', 'alt' => 'NeuroVault sign-in screen with dark glassmorphism styling', 'caption' => 'Auth &mdash; sign-in screen with the current dark theme'],
                            ['src' => 'neurovault-1.webp', 'alt' => 'NeuroVault dashboard showing today\'s sales, active e-vouchers, low stock items, a daily sales chart, and top categories', 'caption' => 'Dashboard &mdash; today\'s sales, e-vouchers, daily sales chart, and top categories'],
                            ['src' => 'neurovault-2.webp', 'alt' => 'NeuroVault POS terminal with a book added to the cart', 'caption' => 'POS terminal &mdash; name/ISBN search, live cart, customer lookup'],
                            ['src' => 'neurovault-3.webp', 'alt' => 'NeuroVault payment modal with Cash, M-Pesa, and E-Voucher options', 'caption' => 'Checkout &mdash; multi-method payment (cash, M-Pesa, e-voucher)'],
                            ['src' => 'neurovault-4.webp', 'alt' => 'NeuroVault payment modal with an M-Pesa payment applied and remaining balance at zero', 'caption' => 'Split-tender payments &mdash; combine cash, M-Pesa, and e-vouchers on one sale'],
                            ['src' => 'neurovault-5.webp', 'alt' => 'NeuroVault printable receipt with itemized sale and payment breakdown', 'caption' => 'Receipt &mdash; printable/PDF receipt generated on sale completion'],
                        ];
                    @endphp

                    <div id="nv-carousel" class="glass-card rounded-xl overflow-hidden mx-auto" style="width: min(100%, 1200px); transform: none;">
                        <div class="relative w-full" style="aspect-ratio: 16 / 9; background: rgba(0,0,0,0.25);">
                            @foreach ($nvShots as $i => $shot)
                                <img src="/images/neurovault/{{ $shot['src'] }}" alt="{{ $shot['alt'] }}"
                                     data-slide="{{ $i }}"
                                     class="nv-slide absolute inset-0 w-full h-full object-contain transition-opacity duration-500 {{ $i === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                            @endforeach
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                            <p class="font-mono text-[13px] text-white/70 min-w-0 flex-1" id="nv-caption" aria-live="polite">{!! $nvShots[0]['caption'] !!}</p>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" id="nv-prev" aria-label="Previous screenshot" class="w-9 h-9 rounded text-white/80 hover:text-white text-lg leading-none cursor-pointer">&lsaquo;</button>
                                @foreach ($nvShots as $i => $shot)
                                    <button type="button" data-dot="{{ $i }}" aria-label="Show screenshot {{ $i + 1 }} of {{ count($nvShots) }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                            class="nv-dot w-6 h-9 flex items-center justify-center cursor-pointer">
                                        <span class="block w-2.5 h-2.5 rounded-full" style="background: {{ $i === 0 ? 'var(--color-tangerine)' : 'rgba(255,255,255,0.35)' }};"></span>
                                    </button>
                                @endforeach
                                <button type="button" id="nv-next" aria-label="Next screenshot" class="w-9 h-9 rounded text-white/80 hover:text-white text-lg leading-none cursor-pointer">&rsaquo;</button>
                                <button type="button" id="nv-toggle" aria-pressed="false" class="font-mono text-[13px] text-white/80 hover:text-white px-3 h-9 rounded border cursor-pointer ml-2" style="border-color: rgba(255,255,255,0.2);">pause</button>
                            </div>
                        </div>
                        <div class="px-5 pb-3">
                            <a id="nv-full" href="{{ asset('images/neurovault/' . $nvShots[0]['src']) }}" target="_blank" rel="noopener" class="font-mono text-[13px] underline underline-offset-4 text-white/70 hover:text-white">open this screenshot full size</a>
                        </div>
                    </div>
                    <p class="font-mono text-[13px] text-white/65 px-1 mt-2">use the arrows or dots to browse; the slideshow pauses when you hover over it or press pause.</p>

                    <script>
                        (function () {
                            var captions = @json(array_column($nvShots, 'caption'));
                            var files = @json(array_map(fn ($s) => asset('images/neurovault/' . $s['src']), $nvShots));
                            var box = document.getElementById('nv-carousel');
                            var slides = box.querySelectorAll('.nv-slide');
                            var dots = box.querySelectorAll('.nv-dot');
                            var captionEl = document.getElementById('nv-caption');
                            var fullEl = document.getElementById('nv-full');
                            var toggle = document.getElementById('nv-toggle');
                            var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                            var active = 0, timer = null, paused = reduced, hovering = false;

                            function show(i) {
                                active = (i + slides.length) % slides.length;
                                slides.forEach(function (el, idx) {
                                    el.classList.toggle('opacity-100', idx === active);
                                    el.classList.toggle('opacity-0', idx !== active);
                                    el.classList.toggle('pointer-events-none', idx !== active);
                                });
                                dots.forEach(function (el, idx) {
                                    el.setAttribute('aria-current', idx === active ? 'true' : 'false');
                                    el.firstElementChild.style.background = idx === active ? 'var(--color-tangerine)' : 'rgba(255,255,255,0.35)';
                                });
                                captionEl.innerHTML = captions[active];
                                fullEl.href = files[active];
                            }
                            function schedule() {
                                clearInterval(timer);
                                if (!paused && !hovering) timer = setInterval(function () { show(active + 1); }, 5000);
                            }
                            function label() {
                                toggle.textContent = paused ? 'play' : 'pause';
                                toggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
                            }
                            dots.forEach(function (dot) {
                                dot.addEventListener('click', function () { show(parseInt(dot.dataset.dot, 10)); schedule(); });
                            });
                            document.getElementById('nv-prev').addEventListener('click', function () { show(active - 1); schedule(); });
                            document.getElementById('nv-next').addEventListener('click', function () { show(active + 1); schedule(); });
                            toggle.addEventListener('click', function () { paused = !paused; label(); schedule(); });
                            box.addEventListener('mouseenter', function () { hovering = true; schedule(); });
                            box.addEventListener('mouseleave', function () { hovering = false; schedule(); });
                            box.addEventListener('focusin', function () { hovering = true; schedule(); });
                            box.addEventListener('focusout', function () { hovering = false; schedule(); });
                            box.addEventListener('keydown', function (e) {
                                if (e.key === 'ArrowLeft') { show(active - 1); schedule(); }
                                if (e.key === 'ArrowRight') { show(active + 1); schedule(); }
                            });
                            label(); schedule();
                        })();
                    </script>
                </section>

            </article>

            <footer class="px-6 py-8 border-t" style="border-color: rgba(255,255,255,0.06);">
                <div class="max-w-[1600px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-[13px] text-white/55">
                    <span>&copy; {{ date('Y') }} Brian Hinga Njoroge</span>
                    <div class="flex items-center gap-6">
                        <a href="https://github.com/redfang854" target="_blank" rel="noopener" class="hover:text-white transition-colors">GitHub</a>
                        <a href="mailto:hingabayo@gmail.com" class="hover:text-white transition-colors">email</a>
                    </div>
                </div>
            </footer>

        </div>
    </body>
</html>
