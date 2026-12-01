<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Brian Hinga — Software Engineer (Laravel, React, TypeScript)</title>
        <meta name="description" content="Brian Hinga Njoroge — Junior Software Engineer in Nairobi, Kenya. I build and maintain live e-commerce and point-of-sale systems in Laravel, CodeIgniter, React and TypeScript, with a background in Information Security.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Brian Hinga Njoroge">
        <meta property="og:title" content="Brian Hinga — Software Engineer (Laravel, React, TypeScript)">
        <meta property="og:description" content="Brian Hinga Njoroge — Junior Software Engineer in Nairobi, Kenya. I build and maintain live e-commerce and point-of-sale systems in Laravel, CodeIgniter, React and TypeScript, with a background in Information Security.">
        <meta property="og:image" content="https://sudo-hinga.hingabayo.workers.dev/images/profile.webp">
        <meta name="twitter:card" content="summary">
        <meta name="theme-color" content="#1f1f1f">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:500,600,700|inter:400,500,600|jetbrains-mono:400,500" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
            [data-nav] { position: relative; }
            [data-nav][aria-current="true"] { color: var(--color-tangerine) !important; }
            nav[aria-label="Sections"] [data-nav] { min-height: 48px; }
            nav[aria-label="Sections"] [data-nav][aria-current="true"]::before {
                content: ""; position: absolute; top: 0; left: 30%; right: 30%; height: 2px;
                background: var(--color-tangerine); border-radius: 0 0 2px 2px;
            }
            nav[aria-label="Main"] [data-nav] { color: #b0b0b0; font-weight: 500; }
            nav[aria-label="Main"] [data-nav]:hover { color: #fff; }
            nav[aria-label="Main"] [data-nav][aria-current="true"] { color: #ff8a32 !important; }
            nav[aria-label="Main"] [data-nav][aria-current="true"]::after {
                content: ""; position: absolute; left: 0; right: 0; bottom: -6px; height: 2px;
                background: var(--color-tangerine);
            }
            section[id] { scroll-margin-top: 5rem; }
            @media (max-width: 767px) {
                body { padding-bottom: calc(4rem + env(safe-area-inset-bottom)); }
                section[id] { scroll-margin-top: 1rem; }
            }
        </style>
    </head>
    <body class="bg-[var(--color-bg)] text-white antialiased">

        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:px-4 focus:py-2 focus:rounded font-mono text-sm" style="background: var(--color-tangerine); color: #1f1f1f;">skip to content</a>

        {{-- Fixed doodle wallpaper texture layer --}}
        <div class="fixed inset-0 wallpaper-layer pointer-events-none z-0" style="background-image: url('{{ asset('images/doodle-wallpaper.webp') }}');"></div>
        <div class="fixed inset-0 grain-overlay pointer-events-none z-0"></div>

        {{-- Ambient accent glow, kept subtle --}}
        <div class="fixed top-0 left-1/2 -translate-x-1/2 w-[900px] h-[600px] pointer-events-none z-0"
             style="background: radial-gradient(ellipse at center, rgba(70,116,52,0.06), transparent 70%);"></div>

        <div class="relative z-10">

            {{-- ============ NAV ============ --}}
            <header class="fixed top-0 inset-x-0 z-50 glass-nav">
                <nav aria-label="Main" class="w-full px-6 sm:px-10 h-16 grid grid-cols-[1fr_auto_1fr] items-center">
                    <a href="#top" class="justify-self-start font-mono text-sm text-white/90 tracking-tight">
                        <img src="{{ asset('images/bh-logo.svg') }}" alt="Brian Hinga" width="40" height="48" class="h-12 w-auto">
                    </a>
                    <div class="hidden md:flex items-center font-mono text-[14px] justify-self-center" style="gap: clamp(1.5rem, 3.5vw, 3.5rem);">
                        <a href="#experience" data-nav class="hover:text-white transition-colors">experience</a>
                        <a href="#projects" data-nav class="hover:text-white transition-colors">projects</a>
                        <a href="#skills" data-nav class="hover:text-white transition-colors">skills</a>
                        <a href="#approach" data-nav class="hover:text-white transition-colors">approach</a>
                        <a href="#contact" data-nav class="hover:text-white transition-colors">contact</a>
                    </div>
                    <a href="mailto:hingabayo@gmail.com"
                       class="justify-self-end font-mono text-[13px] px-4 py-2 rounded border transition-colors"
                       style="border-color: var(--color-tangerine); color: var(--color-tangerine);">
                        get in touch
                    </a>
                </nav>
            </header>

            {{-- ============ MOBILE BOTTOM NAV ============ --}}
            <nav aria-label="Sections" class="md:hidden fixed bottom-0 inset-x-0 z-50 border-t" style="background: var(--color-bg); border-color: rgba(255,255,255,0.08); padding-bottom: env(safe-area-inset-bottom);">
                <div class="w-full px-1 h-16 grid grid-cols-5 items-stretch text-white/60">
                    <a href="#experience" data-nav class="flex flex-col items-center justify-center gap-1 py-2 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c1.4-3.6 4.3-5.5 7.5-5.5s6.1 1.9 7.5 5.5"></path></svg>
                        <span class="text-[11px] leading-none">Experience</span>
                    </a>
                    <a href="#projects" data-nav class="flex flex-col items-center justify-center gap-1 py-2 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;flex-shrink:0;" aria-hidden="true"><path d="M3.5 7.5h5l1.8 2.2h9.2a1 1 0 0 1 1 1V17a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1v-9.5a1 1 0 0 1 1-1Z"></path></svg>
                        <span class="text-[11px] leading-none">Projects</span>
                    </a>
                    <a href="#skills" data-nav class="flex flex-col items-center justify-center gap-1 py-2 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;flex-shrink:0;" aria-hidden="true"><path d="M8.5 8 4.5 12l4 4"></path><path d="M15.5 8l4 4-4 4"></path></svg>
                        <span class="text-[11px] leading-none">Skills</span>
                    </a>
                    <a href="#approach" data-nav class="flex flex-col items-center justify-center gap-1 py-2 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;flex-shrink:0;" aria-hidden="true"><path d="M5 7h14M5 12h14M5 17h9"></path></svg>
                        <span class="text-[11px] leading-none">Approach</span>
                    </a>
                    <a href="#contact" data-nav class="flex flex-col items-center justify-center gap-1 py-2 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;flex-shrink:0;" aria-hidden="true"><path d="M6.5 3.5h3l1.5 4-2 1.5a11 11 0 0 0 5 5l1.5-2 4 1.5v3a1.5 1.5 0 0 1-1.6 1.5A16 16 0 0 1 5 6.1 1.5 1.5 0 0 1 6.5 3.5Z"></path></svg>
                        <span class="text-[11px] leading-none">Contact</span>
                    </a>
                </div>
            </nav>

            <main id="main">

            {{-- ============ HERO ============ --}}
            <section id="top" class="min-h-screen flex items-center px-6 pt-16">
                <div class="max-w-[1600px] mx-auto w-full py-20">
                <div class="glass-hero rounded-3xl p-8 sm:p-12 grid lg:grid-cols-5 gap-12 items-center">

                    <div class="lg:col-span-3">
                        <div class="font-mono text-sm text-[var(--color-leaf-text)] mb-6 flex items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full" style="background: var(--color-leaf); box-shadow: 0 0 8px var(--color-leaf);" aria-hidden="true"></span>
                            open to opportunities
                        </div>

                        <p class="font-mono text-base sm:text-lg text-white/70 mb-4">
                            Brian Hinga Njoroge &middot; Junior Software Engineer &middot; Nairobi
                        </p>

                        <h1 class="font-display font-semibold text-4xl sm:text-5xl lg:text-6xl leading-[1.08] text-balance mb-6">
                            I build and maintain the software that businesses run on.
                        </h1>

                        <p class="text-lg sm:text-xl text-white/75 max-w-3xl leading-relaxed mb-6">
                            I work on live e-commerce and point-of-sale systems for a Nairobi bookseller:
                            M-Pesa payments, stock and reporting accuracy, and the tests that keep them reliable.
                            My <button type="button" onclick="openDegreeModal()"
                                class="font-bold underline decoration-white/30 underline-offset-4 hover:text-[var(--color-tangerine)] transition-colors cursor-pointer">BSc in Information Security and Forensics</button>
                            shapes how I handle authentication and data integrity.
                        </p>

                        <p class="font-mono text-sm text-white/60 mb-10">
                            PHP &middot; Laravel &middot; CodeIgniter &middot; React &middot; TypeScript &middot; MySQL
                        </p>

                        <div class="flex flex-wrap items-center gap-4">
                            <a href="#projects"
                               class="font-mono text-sm px-6 py-3 rounded font-medium transition-colors"
                               style="background: var(--color-tangerine); color: #1f1f1f;"
                               onmouseover="this.style.background='var(--color-tangerine-hover)'"
                               onmouseout="this.style.background='var(--color-tangerine)'">
                                view my work &rarr;
                            </a>
                            <a href="mailto:hingabayo@gmail.com"
                               class="font-mono text-sm px-6 py-3 rounded border text-white/85 hover:text-white transition-colors"
                               style="border-color: rgba(255,255,255,0.25);">
                                let&rsquo;s work together
                            </a>
                            @if (file_exists(public_path('Brian-Hinga-CV.pdf')))
                                <a href="{{ asset('Brian-Hinga-CV.pdf') }}" download
                                   class="font-mono text-sm px-6 py-3 rounded border text-white/85 hover:text-white transition-colors"
                                   style="border-color: rgba(255,255,255,0.25);">
                                    download CV
                                </a>
                            @endif
                        </div>

                        <div class="mt-16 font-mono text-[13px] text-white/55 flex flex-wrap gap-x-8 gap-y-2">
                            <span>Nairobi, Kenya</span>
                            <span>BSc Information Security &amp; Forensics &mdash; KCA University</span>
                            <span>Junior Software Engineer @ Terra Softworks</span>
                        </div>
                    </div>

                    <div class="lg:col-span-2 flex justify-center lg:justify-end">
                        <div class="relative w-full max-w-md">
                            <div class="absolute inset-0 rounded-2xl" style="background: radial-gradient(ellipse at center, rgba(245,143,32,0.15), transparent 70%); filter: blur(24px);" aria-hidden="true"></div>
                            <img src="{{ asset('images/profile.webp') }}" alt="Portrait of Brian Hinga Njoroge" width="900" height="917"
                                 class="relative w-full rounded-2xl border"
                                 style="border-color: rgba(255,255,255,0.1);">
                        </div>
                    </div>

                </div>
                </div>
            </section>

            {{-- ============ EXPERIENCE ============ --}}
            <section id="experience" class="px-6 py-24 border-t scroll-mt-16" style="border-color: rgba(255,255,255,0.06);">
                <div class="max-w-[1600px] mx-auto">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-2">~/experience</div>
                    <h2 class="font-display font-semibold text-3xl sm:text-4xl mb-6">Production experience</h2>

                    <div class="grid lg:grid-cols-5 gap-10 mb-12">
                        <div class="lg:col-span-3">
                            <p class="text-white/75 leading-relaxed max-w-3xl">
                                At Terra Softworks Limited in Nairobi I work on two live client systems for Half Priced Books Kenya:
                                a Laravel 10 storefront and a CodeIgniter 3 point-of-sale that share one database of 80,000+ products.
                                The work is mostly what real systems need: payments, stock that has to add up, reports people rely on,
                                security fixes, and tests where there were none.
                            </p>
                            <p class="text-white/55 leading-relaxed max-w-3xl mt-4 text-sm">
                                This is team work on shared codebases. Each write-up says what the problem was and what I did,
                                and where a change was designed with or reviewed by the senior developer, it says so.
                                Client code, data and screenshots are not shown here.
                            </p>
                        </div>

                        <div class="glass-card lg:col-span-2 rounded-xl p-6 font-mono text-sm">
                            <ol class="space-y-5 text-white/75">
                                <li>
                                    <div class="text-white">Junior Software Engineer</div>
                                    <div class="text-white/60 text-[13px]">Terra Softworks Limited &middot; January 2026 &ndash; present</div>
                                </li>
                                <li>
                                    <div class="text-white">Software Engineering Intern</div>
                                    <div class="text-white/60 text-[13px]">Terra Softworks Limited &middot; May 2025 &ndash; December 2025</div>
                                </li>
                            </ol>
                        </div>
                    </div>

                    @php
                        $contributions = [
                            ['slug' => 'e-voucher-system', 'title' => 'E-vouchers, end to end', 'tag' => 'built across both systems',
                             'body' => 'Customers buy a voucher online with M-Pesa and spend it online or in a branch, but neither system understood the other\'s vouchers. I built it across the storefront and the POS, after agreeing the design with the senior developer, with server-side deductions on every redemption.'],
                            ['slug' => 'stock-adjustment-negative-stock', 'title' => 'Stock adjustments that failed silently', 'tag' => 'diagnosed and fixed',
                             'body' => 'Adjust Quantity reported success but changed nothing, because two required columns were never filled and the insert failed quietly. I fixed the insert and added a floor so stock cannot go below zero. One stock record had reached -9,998.'],
                            ['slug' => 'query-statistics-pass', 'title' => 'Slow queries, measured', 'tag' => 'measured on a copy of the data',
                             'body' => 'Using the database\'s own query statistics I rewrote the heaviest queries without touching the schema or indexes. The book-list count went from 1,400 ms to 233 ms and a single book from about 900 ms to 8 ms, with results compared by checksum.'],
                            ['slug' => 'code-review-fixes', 'title' => 'Security and permissions fixes', 'tag' => 'from a senior code review',
                             'body' => 'Twelve security fixes, secrets moved out of the code, a log-only gate on the website-to-POS API, and permission screens that now do what the ticked boxes say. Each change has tests, and the permission change defaults to existing access so nobody is locked out.'],
                            ['slug' => 'pos-mpesa-stk-push', 'title' => 'M-Pesa payment requests at the till', 'tag' => 'in progress',
                             'body' => 'The POS reuses the website\'s existing Daraja callback instead of adding a second public endpoint, and typed M-Pesa codes are verified on the server. Routing each payment to the branch\'s own Till is waiting on branch credentials.'],
                            ['slug' => 'ci-and-testing', 'title' => 'From no tests to CI', 'tag' => 'set up in both codebases',
                             'body' => 'PHPUnit in both repositories, including the CodeIgniter 3 POS, which has no built-in test tooling, a full-suite CI workflow on a fresh MySQL 8.0, and a PHP 7.2 syntax gate. 1,800+ test methods now guard changes.'],
                        ];
                    @endphp

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($contributions as $c)
                            <article class="glass-card rounded-xl p-6 flex flex-col">
                                <div class="font-mono text-[13px] text-[var(--color-leaf-text)] mb-3">{{ $c['tag'] }}</div>
                                <h3 class="font-display font-semibold text-xl mb-3">{{ $c['title'] }}</h3>
                                <p class="text-white/70 leading-relaxed text-[15px] mb-5">{{ $c['body'] }}</p>
                                <a href="{{ route('projects.half-priced-books.show', ['slug' => $c['slug']]) }}"
                                   class="mt-auto font-mono text-sm" style="color: var(--color-tangerine);">
                                    read the write-up<span class="sr-only">: {{ $c['title'] }}</span> &rarr;
                                </a>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('projects.half-priced-books') }}" class="font-mono text-sm text-white/80 hover:text-white underline underline-offset-4 decoration-white/30">
                            see all of the Half Priced Books work &rarr;
                        </a>
                    </div>
                </div>
            </section>

            {{-- ============ PROJECTS ============ --}}
            <section id="projects" class="px-6 py-24 border-t scroll-mt-16" style="border-color: rgba(255,255,255,0.06);">
                <div class="max-w-[1600px] mx-auto">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-2">~/projects</div>
                    <h2 class="font-display font-semibold text-3xl sm:text-4xl mb-12">Selected work</h2>

                    <div class="grid lg:grid-cols-3 gap-6">

                        {{-- Half Priced Books --}}
                        <article class="glass-card rounded-xl p-7 flex flex-col relative overflow-hidden">
                            <div class="flex items-center justify-between mb-4">
                                <span class="font-mono text-[13px] px-2.5 py-1 rounded-full" style="background: rgba(245,143,32,0.15); color: var(--color-tangerine);">live in production</span>
                                <span class="font-mono text-[13px] text-white/55">01 &mdash; professional work</span>
                            </div>
                            <h3 class="font-display font-semibold text-2xl mb-3">Half Priced Books</h3>
                            <p class="text-white/70 leading-relaxed mb-5">
                                Junior engineer on a live Laravel 10 storefront and a CodeIgniter 3 POS that share a
                                database of 80,000+ products: M-Pesa payments, query performance, data-integrity and
                                security fixes, automated testing and CI, and a V2 architecture proposal.
                            </p>
                            <div class="rounded-md p-4 mb-5 font-mono text-[13px]" style="background: rgba(0,0,0,0.2);">
                                <div class="text-white/60 mb-2">// book-list query, timed on a copy of the 2 Nov data</div>
                                <div style="color: var(--color-tangerine);">&minus; unused join and unbounded sub-queries</div>
                                <div style="color: var(--color-leaf-text);">+ count query 1,400 ms &rarr; 233 ms, identical results</div>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach (['Laravel 10', 'CodeIgniter 3', 'MySQL', 'M-Pesa Daraja', 'PHPUnit', 'GitHub Actions'] as $tag)
                                    <span class="font-mono text-[13px] px-2.5 py-1 rounded border text-white/65" style="border-color: rgba(255,255,255,0.15);">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('projects.half-priced-books') }}" class="font-mono text-sm inline-flex items-center gap-2 transition-colors" style="color: var(--color-tangerine);">
                                    read the case studies &rarr;
                                </a>
                            </div>
                        </article>

                        {{-- NeuroVault --}}
                        <article class="glass-card rounded-xl p-7 flex flex-col relative overflow-hidden">
                            <div class="flex items-center justify-between mb-4">
                                <span class="font-mono text-[13px] px-2.5 py-1 rounded-full" style="background: rgba(70,116,52,0.18); color: #8fc77a;">in progress</span>
                                <span class="font-mono text-[13px] text-white/55">02 &mdash; independent project</span>
                            </div>
                            <h3 class="font-display font-semibold text-2xl mb-3">NeuroVault</h3>
                            <p class="text-white/70 leading-relaxed mb-5">
                                My own full-stack rebuild of the kind of legacy CodeIgniter 3 POS I maintain at work:
                                a Laravel 13 REST API with a React 18 and TypeScript frontend. 71 models, about 230
                                routes, role-based access with Sanctum and Spatie Permissions, and 450 automated tests.
                            </p>
                            <div class="rounded-md p-4 mb-5 font-mono text-[13px]" style="background: rgba(0,0,0,0.2);">
                                <div class="text-white/60 mb-2">// search and reporting, 80k-product catalogue</div>
                                <div style="color: var(--color-leaf-text);">+ FULLTEXT search on product name and author</div>
                                <div style="color: var(--color-leaf-text);">+ 60&ndash;300 s caching on reporting endpoints</div>
                                <div class="text-white/60 mt-2">benchmark timings: pending</div>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach (['Laravel 13', 'React 18', 'TypeScript', 'Sanctum', 'MySQL'] as $tag)
                                    <span class="font-mono text-[13px] px-2.5 py-1 rounded border text-white/65" style="border-color: rgba(255,255,255,0.15);">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('projects.neurovault') }}" class="font-mono text-sm inline-flex items-center gap-2 transition-colors" style="color: var(--color-tangerine);">
                                    read the case study &rarr;
                                </a>
                            </div>
                        </article>

                        {{-- APEX --}}
                        <article class="glass-card rounded-xl p-7 flex flex-col relative overflow-hidden">
                            <div class="flex items-center justify-between mb-4">
                                <span class="font-mono text-[13px] px-2.5 py-1 rounded-full" style="background: rgba(70,116,52,0.18); color: #8fc77a;">live</span>
                                <span class="font-mono text-[13px] text-white/55">03 &mdash; independent project</span>
                            </div>
                            <h3 class="font-display font-semibold text-2xl mb-3">APEX</h3>
                            <p class="text-white/70 leading-relaxed mb-5">
                                A dashboard for six sports, built and maintained solo: live data through allow-listed
                                serverless proxies, a historical F1 layer of 26,000+ results on Neon Postgres, 266 passing tests,
                                and CI that fails the build if a secret ends up in the bundle.
                            </p>
                            <div class="rounded-md p-4 mb-5 font-mono text-[13px]" style="background: rgba(0,0,0,0.2);">
                                <div class="text-white/60 mb-2">// honest data</div>
                                <div style="color: var(--color-leaf-text);">+ football and F1 live; WRC, boxing and rugby labelled as snapshots</div>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach (['React 19', 'Vite', 'Vercel Functions', 'Neon Postgres', 'Vitest'] as $tag)
                                    <span class="font-mono text-[13px] px-2.5 py-1 rounded border text-white/65" style="border-color: rgba(255,255,255,0.15);">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('projects.apex') }}" class="font-mono text-sm inline-flex items-center gap-2 transition-colors" style="color: var(--color-tangerine);">
                                    read the case study &rarr;
                                </a>
                            </div>
                        </article>

                    </div>
                </div>
            </section>

            {{-- ============ SKILLS ============ --}}
            <section id="skills" class="px-6 py-24 border-t scroll-mt-16" style="border-color: rgba(255,255,255,0.06);">
                <div class="max-w-[1600px] mx-auto">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-2">~/skills</div>
                    <h2 class="font-display font-semibold text-3xl sm:text-4xl mb-3">What I can do, and where I&rsquo;ve done it</h2>
                    <p class="text-white/65 max-w-2xl mb-12">Grouped by engineering responsibility, each with a real example you can check in the work above.</p>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @php
                            $skillGroups = [
                                ['Backend engineering', ['PHP 8', 'Laravel 10 / 12 / 13', 'CodeIgniter 3', 'REST APIs'], 'NeuroVault API: about 230 routes with token auth and role-based access. Live Laravel 10 storefront and CodeIgniter 3 POS at work.'],
                                ['Frontend engineering', ['React', 'TypeScript', 'Vite', 'Zustand', 'jQuery / DataTables'], 'NeuroVault POS terminal with split-tender payments; APEX six-sport dashboard with one lazy-loaded route per sport.'],
                                ['Database engineering', ['MySQL', 'PostgreSQL', 'Indexing', 'FULLTEXT search', 'Query profiling'], 'Book-list count query 1,400 ms to 233 ms; an OR-join that stopped MySQL using its indexes, found by profiling.'],
                                ['System integration', ['M-Pesa Daraja (STK Push)', 'External sports and book APIs', 'Callbacks and webhooks'], 'STK Push for orders and e-vouchers; one shared Daraja callback for storefront and POS; APEX across several third-party feeds.'],
                                ['Software quality', ['PHPUnit', 'Vitest', 'GitHub Actions', 'Debugging'], '1,800+ tests across the two client repositories, 450 in NeuroVault, 266 in APEX, each run in CI.'],
                                ['Application security', ['Authentication and RBAC', 'Prepared statements', 'Secrets management', 'Allow-listed proxies'], 'Twelve review fixes at work, secrets moved out of code, an open API proxy closed in APEX. Background in digital forensics and network security.'],
                            ];
                        @endphp

                        @foreach ($skillGroups as [$group, $items, $evidence])
                            <div class="border-l-2 pl-5 py-1" style="border-color: rgba(245,143,32,0.45);">
                                <h3 class="font-display font-semibold text-lg mb-3">{{ $group }}</h3>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @foreach ($items as $item)
                                        <span class="text-sm px-3 py-1 rounded border text-white/80" style="border-color: rgba(255,255,255,0.12); background: rgba(255,255,255,0.03);">{{ $item }}</span>
                                    @endforeach
                                </div>
                                <p class="text-sm text-white/65 leading-relaxed">{{ $evidence }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="font-mono text-[13px] text-white/55 mt-6">Also: Git, Linux (Ubuntu), Python scripting, DBeaver.</p>
                </div>
            </section>

            {{-- ============ APPROACH ============ --}}
            <section id="approach" class="px-6 py-24 border-t scroll-mt-16" style="border-color: rgba(255,255,255,0.06);">
                <div class="max-w-[1600px] mx-auto">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-2">~/approach</div>
                    <h2 class="font-display font-semibold text-3xl sm:text-4xl mb-12">How I approach engineering</h2>

                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach ([
                            ['Find the root cause before patching', 'The stock adjustment that showed success while saving nothing, the cart that stayed full after a sale, and the scanned items that reordered themselves each had a different cause behind the symptom. Fixing the cause meant the same bug could not come back in another form.'],
                            ['Prove it with tests', 'The client repositories went from no tests to 1,800+, and in APEX I checked key tests by reintroducing the bug they guard against and confirming they fail.'],
                            ['Measure before claiming', 'I removed an estimated "billion row comparisons" figure from my own write-up because I had never measured it. Performance claims on this site are timings from a real copy of the data, and NeuroVault\'s are marked pending until I have them.'],
                            ['Do not break what is live', 'The API gate ships log-only first, Admin permissions default to what Admin can already do so nobody is locked out, and the till\'s M-Pesa push stays off the live path until it is finished.'],
                        ] as [$title, $body])
                            <div class="border-l-2 pl-5 py-1" style="border-color: rgba(245,143,32,0.45);">
                                <h3 class="font-display font-semibold text-xl mb-3">{{ $title }}</h3>
                                <p class="text-white/70 leading-relaxed">{{ $body }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ============ CONTACT ============ --}}
            <section id="contact" class="px-6 py-24 border-t scroll-mt-16" style="border-color: rgba(255,255,255,0.06);">
                <div class="max-w-[1600px] mx-auto text-center">
                    <div class="font-mono text-sm text-[var(--color-tangerine)] mb-4">~/contact</div>
                    <h2 class="font-display font-semibold text-3xl sm:text-5xl mb-6 text-balance">
                        Have a software project or an engineering role in mind? Let&rsquo;s talk.
                    </h2>
                    <p class="text-white/70 max-w-xl mx-auto mb-10">
                        I&rsquo;m open to engineering roles and to well-scoped projects.
                        Email is the fastest way to reach me.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-4">
                        <a href="mailto:hingabayo@gmail.com"
                           class="font-mono text-base px-8 py-4 rounded inline-block font-medium transition-colors"
                           style="background: var(--color-tangerine); color: #1f1f1f;"
                           onmouseover="this.style.background='var(--color-tangerine-hover)'"
                           onmouseout="this.style.background='var(--color-tangerine)'">
                            hingabayo@gmail.com
                        </a>
                        <button type="button" id="copy-email" data-email="hingabayo@gmail.com"
                                class="font-mono text-base px-8 py-4 rounded inline-block font-medium text-white/85 hover:text-white border transition-colors cursor-pointer"
                                style="border-color: rgba(255,255,255,0.25);">
                            copy email
                        </button>
                        <a href="https://www.linkedin.com/in/brian-hinga-9608ab364/" target="_blank" rel="noopener"
                           class="font-mono text-base px-8 py-4 rounded inline-block font-medium text-white/85 hover:text-white border transition-colors"
                           style="border-color: rgba(255,255,255,0.25);">
                            LinkedIn
                        </a>
                        <a href="https://github.com/redfang854" target="_blank" rel="noopener"
                           class="font-mono text-base px-8 py-4 rounded inline-block font-medium text-white/85 hover:text-white border transition-colors"
                           style="border-color: rgba(255,255,255,0.25);">
                            GitHub
                        </a>
                        @if (file_exists(public_path('Brian-Hinga-CV.pdf')))
                            <a href="{{ asset('Brian-Hinga-CV.pdf') }}" download
                               class="font-mono text-base px-8 py-4 rounded inline-block font-medium text-white/85 hover:text-white border transition-colors"
                               style="border-color: rgba(255,255,255,0.25);">
                                download CV
                            </a>
                        @endif
                        <a href="tel:+254797250532"
                           class="font-mono text-base px-8 py-4 rounded inline-block font-medium text-white/85 hover:text-white border transition-colors"
                           style="border-color: rgba(255,255,255,0.25);">
                            +254 797 250 532
                        </a>
                    </div>
                    <p id="copy-status" class="font-mono text-[13px] text-white/70 mt-4 min-h-[1.25rem]" role="status" aria-live="polite"></p>
                </div>
            </section>

            </main>

            <footer class="px-6 py-8 pb-24 md:pb-8 border-t" style="border-color: rgba(255,255,255,0.06);">
                <div class="max-w-[1600px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-[13px] text-white/55">
                    <span>&copy; {{ date('Y') }} Brian Hinga Njoroge</span>
                    <div class="flex items-center gap-6">
                        <a href="https://github.com/redfang854" target="_blank" rel="noopener" class="hover:text-white transition-colors">GitHub</a>
                        <a href="https://www.linkedin.com/in/brian-hinga-9608ab364/" target="_blank" rel="noopener" class="hover:text-white transition-colors">LinkedIn</a>
                        <a href="mailto:hingabayo@gmail.com" class="hover:text-white transition-colors">email</a>
                        <span>Nairobi, Kenya</span>
                    </div>
                </div>
            </footer>

        </div>

        {{-- ============ DEGREE CERTIFICATE MODAL ============ --}}
        <div id="degree-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-8" style="background: rgba(15,15,15,0.75); backdrop-filter: blur(4px);" onclick="if(event.target === this) closeDegreeModal()">
            <div role="dialog" aria-modal="true" aria-labelledby="degree-modal-title" class="glass-card rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden flex flex-col" style="background: rgba(44,44,44,0.92);">
                <div class="flex items-center justify-between px-6 py-4 border-b" style="border-color: rgba(255,255,255,0.08);">
                    <h2 id="degree-modal-title" class="font-mono text-sm text-white/80 font-normal">BSc Information Security &amp; Forensics &mdash; KCA University</h2>
                    <button type="button" id="degree-close" onclick="closeDegreeModal()" aria-label="Close certificate" class="text-white/70 hover:text-white transition-colors font-mono text-xl leading-none px-2 py-1">&times;</button>
                </div>
                <div class="overflow-auto p-4 sm:p-6">
                    <img src="{{ asset('images/degree-certificate.webp') }}" alt="Brian Hinga Njoroge — Bachelor of Science in Information Security and Forensics degree certificate, KCA University" class="w-full h-auto rounded-lg">
                </div>
            </div>
        </div>

        <script>

            (function () {
                var links = document.querySelectorAll('[data-nav]');
                var ids = ['experience', 'projects', 'skills', 'approach', 'contact'];
                var secs = ids.map(function (id) { return document.getElementById(id); }).filter(Boolean);
                if (!secs.length) return;
                function setActive(id) {
                    links.forEach(function (l) {
                        l.setAttribute('aria-current', l.getAttribute('href') === '#' + id ? 'true' : 'false');
                    });
                }
                function update() {
                    var line = window.innerHeight * 0.35, cur = null;
                    secs.forEach(function (sec) { if (sec.getBoundingClientRect().top <= line) cur = sec.id; });
                    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) cur = secs[secs.length - 1].id;
                    setActive(cur);
                }
                var t = null;
                window.addEventListener('scroll', function () { if (!t) t = setTimeout(function () { t = null; update(); }, 60); }, { passive: true });
                window.addEventListener('resize', update);
                update();
            })();
            var degreeTrigger = null;
            function openDegreeModal() {
                var modal = document.getElementById('degree-modal');
                degreeTrigger = document.activeElement;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                document.getElementById('degree-close').focus();
            }
            function closeDegreeModal() {
                var modal = document.getElementById('degree-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
                if (degreeTrigger && degreeTrigger.focus) degreeTrigger.focus();
            }
            document.addEventListener('keydown', function (e) {
                var modal = document.getElementById('degree-modal');
                if (modal.classList.contains('hidden')) return;
                if (e.key === 'Escape') closeDegreeModal();
                if (e.key === 'Tab') { e.preventDefault(); document.getElementById('degree-close').focus(); }
            });

            (function () {
                var btn = document.getElementById('copy-email');
                var status = document.getElementById('copy-status');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var email = btn.getAttribute('data-email');
                    function done(msg) { status.textContent = msg; setTimeout(function () { status.textContent = ''; }, 3000); }
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(email).then(function () { done('Copied ' + email); }, function () { done('Could not copy. My email is ' + email); });
                    } else {
                        done('My email is ' + email);
                    }
                });
            })();
        </script>
    </body>
</html>
