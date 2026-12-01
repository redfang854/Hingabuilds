<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>APEX — Brian Hinga</title>
        <meta name="description" content="APEX: a multi-sport dashboard for six sports, built on locked-down serverless API proxies, free-tier engineering, and a tested, documented codebase.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Brian Hinga Njoroge">
        <meta property="og:title" content="APEX — Brian Hinga">
        <meta property="og:description" content="APEX: a multi-sport dashboard for six sports, built on locked-down serverless API proxies, free-tier engineering, and a tested, documented codebase.">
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
             style="background: radial-gradient(ellipse at center, rgba(70,116,52,0.08), transparent 70%);"></div>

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
                    <span class="font-mono text-[13px] px-2.5 py-1 rounded-full" style="background: rgba(70,116,52,0.18); color: var(--color-leaf-text);">live</span>
                    <span class="font-mono text-[13px] text-white/60">independent project</span>
                </div>

                <h1 class="font-display font-semibold text-4xl sm:text-5xl mb-6 text-balance">APEX</h1>
                <p class="text-xl text-white/70 leading-relaxed max-w-2xl mb-8 text-balance">
                    A multi-sport dashboard for six sports &mdash; Football, F1, MMA/UFC, Boxing, Rugby, and
                    WRC &mdash; built, deployed, and maintained solo. The interesting part isn't the scoreboards:
                    it's keeping API keys safe, staying inside free-tier limits, and being honest about where
                    every number comes from.
                </p>

                <a href="https://sports-dashboard-redfang.vercel.app" target="_blank" rel="noopener"
                   class="font-mono text-sm px-6 py-3 rounded font-medium transition-colors inline-block mb-16"
                   style="background: var(--color-tangerine); color: #1f1f1f;"
                   onmouseover="this.style.background='var(--color-tangerine-hover)'"
                   onmouseout="this.style.background='var(--color-tangerine)'">
                    view live site &rarr;
                </a>

                <div class="flex flex-wrap gap-2 mb-16">
                    @foreach (['React 19', 'Vite', 'Vercel Functions', 'Neon Postgres', 'Upstash Redis', 'Vitest', 'GitHub Actions'] as $tag)
                        <span class="font-mono text-[13px] px-2.5 py-1 rounded border text-white/65" style="border-color: rgba(255,255,255,0.12);">{{ $tag }}</span>
                    @endforeach
                </div>

                {{-- Why built --}}
                <nav aria-label="On this page" class="mb-12 font-mono text-[13px] flex flex-wrap gap-x-5 gap-y-2 text-white/70">
                    <a href="#the-problem" class="underline underline-offset-4 decoration-white/30 hover:text-white">the problem</a>
                    <a href="#architecture" class="underline underline-offset-4 decoration-white/30 hover:text-white">architecture</a>
                    <a href="#how-data-gets-to-the-screen" class="underline underline-offset-4 decoration-white/30 hover:text-white">how data gets to the screen</a>
                    <a href="#what-i-d-point-a-reviewer-at" class="underline underline-offset-4 decoration-white/30 hover:text-white">what I'd point a reviewer at</a>
                    <a href="#screenshots" class="underline underline-offset-4 decoration-white/30 hover:text-white">screenshots</a>
                </nav>

                <section id="the-problem" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// the problem</div>
                    <p class="text-white/70 leading-relaxed max-w-4xl">
                        I follow six sports &mdash; Football, F1, MMA, Boxing, Rugby, and WRC &mdash; and every one
                        of them lives on a different site with a different layout. APEX started as a way to fix
                        that for myself: one fast page per sport with standings, results, fixtures and the latest
                        headlines. The harder problem turned out to be the data: six sources, three of them with
                        no free live API, all on free plans with tight limits.
                    </p>
                </section>

                {{-- Architecture --}}
                <section id="architecture" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// architecture</div>
                    <ul class="space-y-4 text-white/70 leading-relaxed">
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A React SPA with one URL per sport.</span> Each sport is its own route (<code class="font-mono text-sm">/f1</code>, <code class="font-mono text-sm">/boxing</code>&hellip;) and its own lazily loaded code chunk, so reloads and shared links land on the right page and the first download is just the shell (77&nbsp;KB gzipped).</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Serverless proxies that hold the keys.</span> football-data.org, API-Football and the Cito API are called through Vercel functions that add the key server-side. Each proxy forwards only an allow-list of endpoint shapes, rate-limits per IP with Upstash Redis, and caches at the edge &mdash; so the keys never reach the browser and a stranger can't use the site as a free relay for my quotas.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Free-tier engineering.</span> Football data allows 10 requests a minute and squad data 100 a day. Edge caching, one shared request per league table, a single retry on rate limits, and a permanent per-browser cache for club matching keep the site inside those limits.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Honest data.</span> F1 and football are live; news comes from BBC Sport and Autosport RSS. WRC, boxing and rugby have no usable free live source, so they're snapshots refreshed from Wikipedia by a script that parses tables by column name, validates the result, and refuses to write anything suspicious. Every snapshot shows its date and turns into a warning if it goes stale; live views say &ldquo;unavailable&rdquo; instead of quietly showing old numbers.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A historical F1 layer</span> on Neon Postgres (26,000+ historical results) that powers each driver's career profile independently of the live API.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">No accounts, by design.</span> An earlier version had sign-in, a live chat and an admin CMS. I removed all three once they stopped earning their keep &mdash; no personal data to protect, about 185&nbsp;KB less JavaScript, and four fewer write endpoints.</span>
                        </li>
                    </ul>
                    <p class="font-mono text-[13px] text-white/55 mt-6">
                        note: two early commits had an API key hard-coded in source. The key has been rotated, and CI
                        now fails on hard-coded keys, committed .env files, or anything secret-shaped in the built bundle.
                    </p>
                </section>

                {{-- Data lifecycle --}}
                <section id="how-data-gets-to-the-screen" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// how data gets to the screen</div>
                    <figure class="max-w-4xl">
                        <svg viewBox="0 0 900 270" role="img" aria-labelledby="apex-flow-title apex-flow-desc" class="w-full h-auto">
                            <title id="apex-flow-title">APEX data lifecycle</title>
                            <desc id="apex-flow-desc">Live football, F1 and UFC data and news feeds reach Vercel serverless functions, which add the API key, allow-list the endpoint, rate-limit with Upstash Redis and cache at the edge. F1 history is read from Neon Postgres. Rugby, boxing and WRC are labelled snapshots refreshed from Wikipedia by a script. The React app shows one route per sport.</desc>
                            <defs>
                                <marker id="apex-arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0L10 5L0 10z" fill="rgba(255,255,255,0.55)"/></marker>
                            </defs>
                            <g font-family="JetBrains Mono, monospace" font-size="13" fill="#fff">
                                <rect x="10" y="20" width="210" height="130" rx="10" fill="rgba(255,255,255,0.05)" stroke="rgba(255,255,255,0.3)"/>
                                <text x="115" y="48" text-anchor="middle">Live sources</text>
                                <text x="115" y="75" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">football-data.org</text>
                                <text x="115" y="94" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">API-Football, Cito (UFC)</text>
                                <text x="115" y="113" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">BBC / Autosport RSS</text>

                                <rect x="10" y="175" width="210" height="75" rx="10" fill="rgba(255,255,255,0.05)" stroke="rgba(255,255,255,0.3)" stroke-dasharray="5 4"/>
                                <text x="115" y="205" text-anchor="middle">Snapshots</text>
                                <text x="115" y="226" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">WRC, boxing, rugby</text>

                                <rect x="300" y="20" width="250" height="130" rx="10" fill="rgba(245,143,32,0.10)" stroke="rgba(245,143,32,0.7)"/>
                                <text x="425" y="48" text-anchor="middle">Vercel functions</text>
                                <text x="425" y="75" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">key added server-side</text>
                                <text x="425" y="94" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">allow-listed endpoints</text>
                                <text x="425" y="113" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">rate limit (Upstash), edge cache</text>

                                <rect x="300" y="175" width="250" height="75" rx="10" fill="rgba(70,116,52,0.18)" stroke="rgba(70,116,52,0.9)"/>
                                <text x="425" y="205" text-anchor="middle">Neon Postgres</text>
                                <text x="425" y="226" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">F1 history, driver profiles</text>

                                <rect x="640" y="60" width="250" height="150" rx="10" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.35)"/>
                                <text x="765" y="95" text-anchor="middle">React 19 app</text>
                                <text x="765" y="122" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">one lazy route per sport</text>
                                <text x="765" y="141" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">live vs snapshot labelled</text>
                                <text x="765" y="160" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="11">race-safe fetch hook</text>
                            </g>
                            <g stroke="rgba(255,255,255,0.55)" stroke-width="1.5" fill="none" marker-end="url(#apex-arrow)">
                                <path d="M220 85 H298"/>
                                <path d="M550 85 H638"/>
                                <path d="M550 212 H600 V160 H638"/>
                                <path d="M220 212 H298" stroke-dasharray="5 4"/>
                            </g>
                        </svg>
                        <figcaption class="font-mono text-[13px] text-white/60 mt-3">Simplified from the architecture doc in the repository. Live F1 results come straight from the public Jolpica API in the browser (no key), so they skip the functions. Snapshots are refreshed by a script and shipped with the app.</figcaption>
                    </figure>
                    <ul class="space-y-4 text-white/70 leading-relaxed max-w-4xl mt-8">
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Sources that disagree.</span> football-data.org and API-Football use different ids for the same club, so clubs are matched by search with a confidence threshold, and the match is cached in the browser because the ids never change.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Failures and gaps.</span> Live data never silently falls back to stale data, and sports with no free live source are labelled as snapshots rather than passed off as live.</span>
                        </li>
                    </ul>
                </section>

                {{-- Engineering --}}
                <section id="what-i-d-point-a-reviewer-at" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">// what I'd point a reviewer at</div>
                    <ul class="space-y-4 text-white/70 leading-relaxed">
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Closing an open relay.</span> An audit found the original proxies forwarded <em>any</em> endpoint with my key attached and allowed every origin. The fix was an allow-list guard plus a CI test that fails if any route forwards a caller-supplied endpoint without it.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Tests that are proven to catch regressions.</span> 260+ unit and feature tests (Vitest + Testing Library), fully offline. Key ones were checked by reintroducing the bug they guard against and confirming the suite failed.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">CI as the safety net.</span> GitHub Actions runs lint, the tests, a build with no secrets present, and a scan of the built bundle for anything secret-shaped, on every push.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">A race-safe data hook.</span> The shared <code class="font-mono text-sm">useFetch</code> hook ignores responses for arguments that are no longer current, so switching leagues quickly can't show the wrong table.</span>
                        </li>
                        <li class="flex gap-3">
                            <span style="color: var(--color-leaf-text);">&gt;</span>
                            <span><span class="text-white">Written down.</span> A <code class="font-mono text-sm">docs/</code> folder covers the architecture (with a diagram), every API route, setup, testing, the security threat model, eleven decision records with their trade-offs, and maintenance runbooks.</span>
                        </li>
                    </ul>
                </section>

                {{-- Screenshots --}}
                <section id="screenshots" class="mb-16 scroll-mt-24">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-6">// screenshots</div>

                    @php
                        $apexShots = [
                            ['src' => 'apex-20.webp', 'alt' => 'APEX football tab with Sports Recents headlines and league leaders', 'caption' => 'Football &mdash; latest BBC Sport headlines and the leader of each league'],
                            ['src' => 'apex-21.webp', 'alt' => 'APEX Premier League standings table marked live data', 'caption' => 'Football &mdash; live Premier League standings'],
                            ['src' => 'apex-22.webp', 'alt' => 'APEX Premier League fixtures list with kickoff times', 'caption' => 'Football &mdash; upcoming fixtures with kickoff times'],
                            ['src' => 'apex-23.webp', 'alt' => 'APEX Arsenal squad modal with player photos grouped by position', 'caption' => 'Football &mdash; club squads with photos, filterable by position'],
                            ['src' => 'apex-24.webp', 'alt' => 'APEX Arsenal form modal showing the last 10 results', 'caption' => 'Football &mdash; a club\'s last 10 results and form'],
                            ['src' => 'apex-25.webp', 'alt' => 'APEX Formula 1 tab with headlines, next-race countdown and championship leaders', 'caption' => 'F1 &mdash; next-race countdown, championship leaders and headlines'],
                            ['src' => 'apex-26.webp', 'alt' => 'APEX Formula 1 drivers\' and constructors\' championship standings', 'caption' => 'F1 &mdash; live drivers\' and constructors\' championships'],
                            ['src' => 'apex-27.webp', 'alt' => 'APEX MMA tab with next UFC card countdown and recent results', 'caption' => 'MMA &mdash; next UFC card countdown, latest event and results'],
                            ['src' => 'apex-28.webp', 'alt' => 'APEX boxing tab with unified champions and latest title changes', 'caption' => 'Boxing &mdash; unified champions and latest title changes'],
                            ['src' => 'apex-29.webp', 'alt' => 'APEX boxer profile modal for Naoya Inoue showing record and belts', 'caption' => 'Boxing &mdash; fighter profile with record, KO rate and belts held'],
                            ['src' => 'apex-30.webp', 'alt' => 'APEX rugby tab with Six Nations table and recent Premiership results', 'caption' => 'Rugby &mdash; Six Nations, URC and Premiership tables with recent results'],
                            ['src' => 'apex-31.webp', 'alt' => 'APEX WRC tab with 2026 final driver standings and rally calendar', 'caption' => 'WRC &mdash; final driver standings and the 2026 rally calendar'],
                        ];
                    @endphp

                    <div id="apex-carousel" class="glass-card rounded-xl overflow-hidden mx-auto" style="width: min(100%, 1200px); transform: none;">
                        <div class="relative w-full" style="aspect-ratio: 16 / 9; background: rgba(0,0,0,0.25);">
                            @foreach ($apexShots as $i => $shot)
                                <img src="/images/apex/{{ $shot['src'] }}" alt="{{ $shot['alt'] }}"
                                     data-slide="{{ $i }}"
                                     class="apex-slide absolute inset-0 w-full h-full object-contain transition-opacity duration-500 {{ $i === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                            @endforeach
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                            <p class="font-mono text-[13px] text-white/70 min-w-0 flex-1" id="apex-caption" aria-live="polite">{!! $apexShots[0]['caption'] !!}</p>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" id="apex-prev" aria-label="Previous screenshot" class="w-9 h-9 rounded text-white/80 hover:text-white text-lg leading-none cursor-pointer">&lsaquo;</button>
                                @foreach ($apexShots as $i => $shot)
                                    <button type="button" data-dot="{{ $i }}" aria-label="Show screenshot {{ $i + 1 }} of {{ count($apexShots) }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                            class="apex-dot w-6 h-9 flex items-center justify-center cursor-pointer">
                                        <span class="block w-2.5 h-2.5 rounded-full" style="background: {{ $i === 0 ? 'var(--color-tangerine)' : 'rgba(255,255,255,0.35)' }};"></span>
                                    </button>
                                @endforeach
                                <button type="button" id="apex-next" aria-label="Next screenshot" class="w-9 h-9 rounded text-white/80 hover:text-white text-lg leading-none cursor-pointer">&rsaquo;</button>
                                <button type="button" id="apex-toggle" aria-pressed="false" class="font-mono text-[13px] text-white/80 hover:text-white px-3 h-9 rounded border cursor-pointer ml-2" style="border-color: rgba(255,255,255,0.2);">pause</button>
                            </div>
                        </div>
                        <div class="px-5 pb-3">
                            <a id="apex-full" href="{{ asset('images/apex/' . $apexShots[0]['src']) }}" target="_blank" rel="noopener" class="font-mono text-[13px] underline underline-offset-4 text-white/70 hover:text-white">open this screenshot full size</a>
                        </div>
                    </div>
                    <p class="font-mono text-[13px] text-white/65 px-1 mt-2">use the arrows or dots to browse; the slideshow pauses when you hover over it or press pause.</p>

                    <script>
                        (function () {
                            var captions = @json(array_column($apexShots, 'caption'));
                            var files = @json(array_map(fn ($s) => asset('images/apex/' . $s['src']), $apexShots));
                            var box = document.getElementById('apex-carousel');
                            var slides = box.querySelectorAll('.apex-slide');
                            var dots = box.querySelectorAll('.apex-dot');
                            var captionEl = document.getElementById('apex-caption');
                            var fullEl = document.getElementById('apex-full');
                            var toggle = document.getElementById('apex-toggle');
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
                            document.getElementById('apex-prev').addEventListener('click', function () { show(active - 1); schedule(); });
                            document.getElementById('apex-next').addEventListener('click', function () { show(active + 1); schedule(); });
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

                <p class="text-white/60 text-sm">
                    Live at <a href="https://sports-dashboard-redfang.vercel.app" target="_blank" rel="noopener" class="underline" style="color: var(--color-tangerine);">sports-dashboard-redfang.vercel.app</a>
                    &mdash; source and docs on <a href="https://github.com/redfang854/sports-dashboard" target="_blank" rel="noopener" class="underline" style="color: var(--color-tangerine);">GitHub</a>
                    (<a href="https://github.com/redfang854/sports-dashboard/tree/main/docs" target="_blank" rel="noopener" class="underline" style="color: var(--color-tangerine);">architecture &amp; decisions</a>).
                </p>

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
