<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Exhibition - {{ config('app.name', 'Sels-Pitts') }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: radial-gradient(ellipse at top, #14246b 0%, #0a1740 45%, #050b24 100%) fixed; }
        .scene { perspective: 1000px; }
        .card3d {
            position: relative; overflow: hidden; transform-style: preserve-3d;
            background: linear-gradient(145deg, #1b2c6b 0%, #101d4d 55%, #0a1438 100%);
            border: 1px solid rgba(255,255,255,.08); border-bottom-color: rgba(0,0,0,.5);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.18), inset 0 -3px 6px rgba(0,0,0,.35),
                        0 1px 0 #070e2b, 0 3px 0 #060c26, 0 6px 0 #050a20, 0 18px 30px rgba(0,0,0,.55);
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .card3d:hover { transform: translateY(-6px) rotateX(4deg) rotateY(-3deg);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.25), inset 0 -3px 6px rgba(0,0,0,.35),
                        0 1px 0 #070e2b, 0 3px 0 #060c26, 0 6px 0 #050a20, 0 28px 40px rgba(0,0,0,.65), 0 0 22px rgba(212,175,55,.18); }
        .gold-banner { height: 5px; margin: -1.25rem -1.25rem 1rem; background: linear-gradient(90deg, #8a6a14, #f5d76e 25%, #d4af37 50%, #f5d76e 75%, #8a6a14); box-shadow: 0 1px 6px rgba(212,175,55,.5); }
        .rate { writing-mode: vertical-lr; direction: rtl; width: 1.25rem; height: 100%; min-height: 8rem; flex: 1; cursor: pointer; accent-color: var(--c, #64748b); }
        .card3d.paper { background: #fff; color: #000; border-color: #e5e7eb; }
        .card3d.still:hover { transform: none; }
        .pill { border: 1px solid rgba(251,191,36,.3); background: #101d4d; color: #cbd5e1; border-radius: 9999px; padding: .3rem .8rem; font-size: .75rem; font-weight: 600; white-space: nowrap; transition: .15s; }
        .pill:hover { border-color: #fbbf24; color: #fff; }
        .pill.on { background: linear-gradient(90deg, #b8901f, #f5d76e); color: #1a1405; border-color: #f5d76e; }
        .article-body p { margin: 0 0 .75rem; }
        .article-body h2 { font-size: 1.25rem; font-weight: 700; margin: 1rem 0 .5rem; }
        .article-body h3 { font-size: 1.05rem; font-weight: 700; margin: .9rem 0 .4rem; }
        .article-body ul { list-style: disc; padding-left: 1.4rem; margin: 0 0 .75rem; }
        .article-body ol { list-style: decimal; padding-left: 1.4rem; margin: 0 0 .75rem; }
        .article-body a { text-decoration: underline; }
        .article-body blockquote { border-left: 3px solid #d4af37; padding-left: .9rem; margin: 0 0 .75rem; font-style: italic; }
        /* Magazine typography */
        .serif, .mag-title, .mag-lead-title, .mag-story-title { font-family: Georgia, 'Iowan Old Style', 'Palatino Linotype', 'Times New Roman', serif; }
        .mag-head { margin-bottom: 1.75rem; text-align: left; }
        .mag-kicker { font-size: .72rem; font-weight: 800; letter-spacing: .24em; text-transform: uppercase; color: #d4af37; }
        .mag-title { margin-top: .35rem; font-size: clamp(1.9rem, 4.2vw, 3rem); font-weight: 700; line-height: 1.05; letter-spacing: -.01em; color: #fff; }
        .mag-deck { margin-top: .55rem; max-width: 42rem; font-size: 1.02rem; font-style: italic; color: #b9c4e6; font-family: Georgia, 'Times New Roman', serif; }
        .mag-rule { margin-top: 1rem; height: 7px; border-top: 3px solid #d4af37; border-bottom: 1px solid #d4af37; }
        .masthead-line { display: flex; align-items: center; gap: 1rem; font-size: .7rem; font-weight: 800; letter-spacing: .26em; text-transform: uppercase; color: #d4af37; }
        .masthead-line::before, .masthead-line::after { content: ""; flex: 1; height: 1px; background: linear-gradient(90deg, transparent, rgba(212,175,55,.7)); }
        .masthead-line::after { transform: scaleX(-1); }

        .paper-page { background: #fff; color: #000; border-radius: .35rem; box-shadow: 0 1px 0 #d9dbe3, 0 18px 40px rgba(0,0,0,.5); border-top: 5px solid #d4af37; }
        .mag-lead-title { font-size: clamp(2rem, 4.4vw, 3.4rem); font-weight: 700; line-height: 1.04; letter-spacing: -.015em; color: #000; }
        .mag-story-title { font-size: 1.45rem; font-weight: 700; line-height: 1.15; color: #000; }
        .mag-topic { font-size: .7rem; font-weight: 800; letter-spacing: .22em; text-transform: uppercase; color: #9a7410; }
        .mag-by { font-size: .72rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #4b5563; }
        .mag-body { font-family: Georgia, 'Iowan Old Style', 'Times New Roman', serif; font-size: 1.04rem; line-height: 1.75; color: #111; }
        .mag-body p { margin: 0 0 .9rem; }
        .mag-body h2 { font-family: Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 1.1rem 0 .5rem; break-after: avoid; }
        .mag-body h3 { font-family: Georgia, serif; font-size: 1.12rem; font-weight: 700; margin: 1rem 0 .4rem; break-after: avoid; }
        .mag-body ul { list-style: disc; padding-left: 1.4rem; margin: 0 0 .9rem; }
        .mag-body ol { list-style: decimal; padding-left: 1.4rem; margin: 0 0 .9rem; }
        .mag-body a { text-decoration: underline; text-decoration-color: #d4af37; text-underline-offset: 3px; }
        .mag-body blockquote { margin: 1rem 0; padding: .2rem 0 .2rem 1.1rem; border-left: 4px solid #d4af37; font-size: 1.25rem; font-style: italic; line-height: 1.45; break-inside: avoid; }
        .dropcap > p:first-of-type::first-letter { float: left; font-family: Georgia, serif; font-size: 4.1rem; line-height: .82; font-weight: 700; padding: .28rem .55rem 0 0; color: #b8901f; }
        .mag-cols { column-gap: 2.5rem; column-rule: 1px solid #e5e7eb; }
        @media (min-width: 1024px) { .mag-cols { column-count: 2; } }
        .mag-sources { margin-top: 1rem; padding-top: .6rem; border-top: 1px solid #d1d5db; font-size: .78rem; color: #374151; }
        .mag-sources a { text-decoration: underline; }
        .story > summary { list-style: none; cursor: pointer; }
        .story > summary::-webkit-details-marker { display: none; }
        .story[open] .story-excerpt { display: none; }
        .story .more::after { content: " ↓"; }
        .story[open] .more { display: none; }
        .story > summary:focus-visible { outline: 2px solid #d4af37; outline-offset: 4px; }
        .tag { display: inline-block; border-radius: .5rem; padding: .05rem .5rem; font-size: .7rem; font-weight: 600; border: 1px solid rgba(251,191,36,.35); color: #fcd34d; }
    </style>
</head>
<body class="min-h-screen text-slate-200 antialiased">
@php
    $sites = config('ai_sites');
    $cats = collect($sites)->pluck('category')->unique()->values();
    $types = ['Member; Free', 'Member; Free / Paid', 'Member; Paid'];
    $articles = \App\Models\Article::live()->paginate(\App\Models\Article::PUBLIC_PER_PAGE, pageName: 'articles');
    $mine = auth()->check() ? \App\Models\Rating::where('user_id', auth()->id())->pluck('score', 'site_key') : collect();
    $community = \App\Models\Rating::selectRaw('site_key, avg(score) as avg, count(*) as votes')->groupBy('site_key')->get()->keyBy('site_key');
@endphp
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 pt-6 pb-4">
        <a href="{{ route('home') }}" class="text-3xl font-extrabold tracking-tight text-amber-300 drop-shadow">Sels-Pitts</a>
        <div class="flex items-center gap-3 text-sm font-semibold">
            @auth
                <span class="hidden text-slate-300 sm:inline">Hi, {{ str(auth()->user()->name)->before(' ') }}</span>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-gradient-to-r from-amber-600 to-amber-300 px-3.5 py-1.5 font-bold text-slate-900 hover:brightness-110">Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="rounded-lg px-3.5 py-1.5 text-slate-200 ring-1 ring-amber-400/40 hover:bg-[#1b2c6b]">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-1.5 text-slate-200 ring-1 ring-amber-400/40 hover:bg-[#1b2c6b]">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="rounded-lg bg-gradient-to-r from-amber-600 to-amber-300 px-3.5 py-1.5 font-bold text-slate-900 hover:brightness-110">Join free</a>
                @endif
            @endauth
        </div>
    </nav>

    <section aria-label="Hero" class="scene mx-auto max-w-7xl px-6 pb-10">
        <div class="card3d still rounded-2xl p-0">
            <div class="gold-banner" style="margin:0 0 0 0"></div>
            <div class="relative overflow-hidden">
                <img src="{{ asset('images/hero.png') }}" alt="AI generated portrait of a woman with voluminous curly black hair fanned out against a white background and bold red lipstick"
                     class="h-80 w-full object-cover sm:h-[28rem] lg:h-auto" style="object-position: 72% 88%">
                <div class="pointer-events-none absolute right-[3%] top-[22%] hidden w-[19%] lg:block text-right font-extrabold uppercase leading-none tracking-wide text-[#0a1740]" style="font-size:clamp(.75rem,2.1vw,2rem)">
                    <span class="block text-[2.2em] text-amber-600">100%</span>
                    <span class="block">AI Generated</span>
                    <span class="block">Art</span>
                </div>
                <span class="absolute bottom-3 left-3 rounded-full bg-[#0a1740] px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-300 shadow-lg lg:hidden">100% AI Generated Art</span>
            </div>
        </div>
    </section>

    @php
        // Pictures live in public/images/gallery. Comments and the "AI Generated" label are edited in the dashboard.
        $everything = \App\Support\Gallery::all()->keyBy('file');
        $featuredFiles = \App\Support\Gallery::featuredFiles();
        // $f: the pictures sprinkled through the magazine (the same ones all day).
        $f = $featuredFiles->map(fn ($file) => $everything[$file])->values();
        // The carousels use the rest, so a picture never shows in two places at once.
        $gallery = $everything->except($featuredFiles->all())->values()->map(fn ($i) => ['url' => $i['url'], 'ai' => $i['ai']]);
    @endphp
    {{-- Masthead --}}
    <header class="mx-auto max-w-7xl px-6 pb-10 pt-2 text-center">
        <p class="masthead-line">Vol. I &middot; {{ now()->format('F Y') }} &middot; Free to read</p>
        <h1 class="mag-title mx-auto mt-5 !text-center" style="font-size: clamp(2.3rem, 6vw, 4.6rem)">The AI Technology <span class="text-amber-300">Exhibition</span></h1>
        <p class="mag-deck mx-auto mt-4 !max-w-4xl !text-center" style="font-size: clamp(1.7rem, 4.2vw, 2.15rem); line-height: 1.25">The latest AI websites, rated from turds 💩 to roses 🌹</p>
    </header>

    {{-- The Gallery --}}
    <section aria-labelledby="gallery-heading" class="mx-auto max-w-7xl px-6 pb-14">
        <x-mag.heading kicker="The Gallery" title="In pictures" id="gallery-heading" deck="Art made with AI. Images generated by AI carry a label." />
        <div class="scene grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ([0, 1, 2] as $w)
                <div class="card3d gwin relative rounded-2xl p-0" data-w="{{ $w }}">
                    <div class="gold-banner" style="margin:0"></div>
                    <div class="gbox relative aspect-[4/3] overflow-hidden bg-[#050b24]"></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Latest stories --}}
    @if ($articles->isNotEmpty())
    <section aria-labelledby="articles-heading" class="mx-auto max-w-7xl px-6 pb-14">
        <x-mag.heading kicker="Latest stories" title="What is new in AI" id="articles-heading" deck="Fresh from the newsroom. Every claim links to its source." />

        @php($lead = $articles->first())
        <article class="paper-page px-6 py-8 sm:px-10 sm:py-10">
            <p class="mag-topic">Cover story &middot; {{ $lead->topic }}</p>
            <h3 class="mag-lead-title mt-3 max-w-4xl">{{ $lead->title }}</h3>
            <p class="mag-by mt-4 border-y border-black/15 py-2">By Sels-Pitts Editorial &nbsp;&middot;&nbsp; {{ ($lead->publish_at ?? $lead->created_at)->format('F j, Y') }} &nbsp;&middot;&nbsp; {{ $lead->readMinutes() }} min read</p>
            <div class="mag-body dropcap mag-cols mt-6">{!! $lead->body !!}</div>
            @if (! empty($lead->sources))
                <p class="mag-sources"><strong>Further reading:</strong>
                    @foreach ($lead->sources as $src)<a href="{{ $src['url'] }}" target="_blank" rel="noopener">{{ $src['label'] }}</a>@if (! $loop->last) &middot; @endif @endforeach
                </p>
            @endif
        </article>

        {{-- Picture spread: two photo cards --}}
        @if ($f->count() >= 2)
            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-mag.photo-card :image="$f[0]" variant="wide" />
                <x-mag.photo-card :image="$f[1]" variant="wide" />
            </div>
        @endif

        @if ($articles->count() > 1)
            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($articles->slice(1) as $art)
                    <article class="paper-page flex flex-col px-6 py-6">
                        <p class="mag-topic">{{ $art->topic }}</p>
                        <h3 class="mag-story-title mt-2">{{ $art->title }}</h3>
                        <p class="mag-by mt-3 border-y border-black/15 py-1.5">{{ ($art->publish_at ?? $art->created_at)->format('M j, Y') }} &nbsp;&middot;&nbsp; {{ $art->readMinutes() }} min read</p>
                        <details class="story mt-4 flex-1">
                            <summary>
                                <span class="story-excerpt mag-body block text-[.95rem]">{{ $art->excerpt(210) }}</span>
                                <span class="more mt-3 inline-block text-sm font-bold uppercase tracking-wider text-[#8a6a14] underline decoration-[#d4af37] underline-offset-4">Read the full story</span>
                            </summary>
                            <div class="mag-body text-[.95rem]">{!! $art->body !!}</div>
                            @if (! empty($art->sources))
                                <p class="mag-sources"><strong>Further reading:</strong>
                                    @foreach ($art->sources as $src)<a href="{{ $src['url'] }}" target="_blank" rel="noopener">{{ $src['label'] }}</a>@if (! $loop->last) &middot; @endif @endforeach
                                </p>
                            @endif
                        </details>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Feature picture: wide photo card --}}
        @if ($f->count() >= 3)
            <x-mag.photo-card :image="$f[2]" variant="feature" class="mt-8" />
        @endif

        {{ $articles->fragment('articles-heading')->links('pagination.exhibit') }}
    </section>
    @endif

    {{-- The Directory --}}
    <section aria-labelledby="directory-heading" class="mx-auto max-w-7xl px-6 pb-6">
        <x-mag.heading kicker="The Directory" title="The sites, rated" id="directory-heading"
            deck="{{ auth()->check() ? 'Slide to rate a site, then press Go to save your verdict.' : 'The editor scores every site, one by one.' }}" />
        @guest
            <p class="-mt-3 mb-5 text-sm text-slate-300"><a href="{{ route('login') }}" class="font-semibold text-amber-300 underline">Log in</a> or <a href="{{ route('register') }}" class="font-semibold text-amber-300 underline">join free</a> to rate the sites yourself.</p>
        @endguest

        {{-- Picture strip: three square photo cards --}}
        @if ($f->count() >= 6)
            <div class="mb-6 grid grid-cols-1 gap-6 sm:grid-cols-3">
                @foreach ([3, 4, 5] as $n)
                    <x-mag.photo-card :image="$f[$n]" variant="square" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Controls --}}
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-6 pb-3 sm:flex-row">
        <input id="q" type="search" placeholder="Search name, description, type or category…" class="flex-1 rounded-xl border-0 bg-[#101d4d] px-4 py-2.5 text-slate-100 placeholder-slate-400 shadow ring-1 ring-amber-400/30 focus:ring-2 focus:ring-amber-400 focus:outline-none">
        <select id="sort" class="rounded-xl border-0 bg-[#101d4d] px-4 py-2.5 text-slate-100 shadow ring-1 ring-amber-400/30">
            <option value="featured">Featured order</option>
            <option value="high">Highest rated 🌹</option>
            <option value="low">Lowest rated 💩</option>
            <option value="alpha">Alphabetical</option>
        </select>
        @auth
            <button id="reset" type="button" class="rounded-xl bg-[#101d4d] px-4 py-2.5 text-sm font-semibold text-amber-300 shadow ring-1 ring-amber-400/30 hover:bg-[#1b2c6b]">Reset my ratings</button>
        @endauth
    </div>
    <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 pb-3">
        <div id="cats" class="flex flex-wrap gap-2">
            <button type="button" class="pill on" data-cat="">All ({{ count($sites) }})</button>
            @foreach ($cats as $c)
                <button type="button" class="pill" data-cat="{{ $c }}">{{ $c }} ({{ collect($sites)->where('category', $c)->count() }})</button>
            @endforeach
        </div>
        <div id="types" class="flex flex-wrap gap-2">
            <button type="button" class="pill on" data-type="">All types</button>
            @foreach ($types as $t)
                <button type="button" class="pill" data-type="{{ $t }}">{{ $t }} ({{ collect($sites)->where('type', $t)->count() }})</button>
            @endforeach
        </div>
    </div>
    <p class="mx-auto max-w-7xl px-6 pb-4 text-sm text-slate-400">
        <span id="count"></span> &middot; Average score: <span id="avg" class="font-semibold text-amber-300"></span>
    </p>

    <main id="grid" class="scene mx-auto grid max-w-7xl grid-cols-1 gap-6 px-6 pb-16 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($sites as $i => $site)
            <article class="card card3d flex flex-col rounded-2xl p-5"
                     data-i="{{ $i }}" data-key="{{ \Illuminate\Support\Str::slug($site['title']) }}" data-title="{{ $site['title'] }}"
                     data-cat="{{ $site['category'] }}" data-type="{{ $site['type'] }}" data-default="{{ $site['rating'] }}" data-mine="{{ $mine[\Illuminate\Support\Str::slug($site['title'])] ?? '' }}"
                     data-search="{{ strtolower($site['title'].' '.$site['category'].' '.$site['type'].' '.$site['tagline']) }}">
                <div class="gold-banner"></div>
                <div class="flex flex-1 items-stretch justify-between gap-3">
                    <div class="flex min-w-0 flex-1 flex-col">
                        <a href="{{ $site['url'] }}" target="_blank" rel="noopener" class="block">
                            <div class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-slate-50 to-slate-200 shadow-md ring-1 ring-amber-400/60">
                                <img src="https://www.google.com/s2/favicons?domain={{ $site['domain'] }}&sz=128" alt="{{ $site['title'] }} logo" loading="lazy" class="h-12 w-12 object-contain"
                                     onerror="this.replaceWith(Object.assign(document.createElement('span'),{className:'text-2xl font-bold text-amber-600',textContent:@js(strtoupper(substr($site['title'], 0, 1)))}))">
                            </div>
                            <h2 class="mt-4 truncate font-serif text-xl font-bold text-white">{{ $site['title'] }}</h2>
                        </a>
                        <p class="mt-1 text-xs leading-snug text-slate-400">{{ $site['tagline'] }}</p>
                        <dl class="mt-2 space-y-1 text-sm text-slate-300">
                            <div><dt class="inline font-medium text-amber-300">Category:</dt> <dd class="inline">{{ $site['category'] }}</dd></div>
                            <div><dt class="inline font-medium text-amber-300">Type:</dt> <dd class="inline">{{ $site['type'] }}</dd></div>
                        </dl>
                        <p class="score mt-3 text-sm font-semibold"></p>
                        @php($c = $community[\Illuminate\Support\Str::slug($site['title'])] ?? null)
                        <p class="community mt-0.5 text-xs text-slate-400">@if ($c)Members: {{ number_format($c->avg, 1) }}/10 · {{ $c->votes }} {{ str('vote')->plural($c->votes) }}@endif</p>
                        <div class="mt-auto flex flex-col gap-2 pt-3">
                            <a href="{{ $site['url'] }}" target="_blank" rel="noopener" class="rounded-lg bg-gradient-to-r from-amber-600 to-amber-300 px-3 py-1.5 text-center text-xs font-bold text-slate-900 hover:brightness-110">Visit Site ↗</a>
                            <button type="button" class="news rounded-lg bg-[#0a1438] px-3 py-1.5 text-xs font-semibold text-slate-200 ring-1 ring-amber-400/30 hover:bg-[#1b2c6b]">📰 {{ count($site['articles']) }} News Articles</button>
                        </div>
                    </div>
                    @auth
                    <div class="flex flex-col items-center justify-between gap-1 text-xl select-none">
                        <button type="button" class="snap-hi leading-none transition hover:scale-125" title="Roses (10)" aria-label="Set rating 10">🌹</button>
                        <input type="range" min="1" max="10" step="1" value="{{ $mine[\Illuminate\Support\Str::slug($site['title'])] ?? $site['rating'] }}" class="rate" aria-label="Your rating for {{ $site['title'] }}, 1 turd to 10 roses">
                        <button type="button" class="snap-lo leading-none transition hover:scale-125" title="Turd (1)" aria-label="Set rating 1">💩</button>
                        <button type="button" class="go mt-1 hidden rounded-md bg-gradient-to-r from-amber-600 to-amber-300 px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-slate-900 shadow hover:brightness-110" aria-label="Save your rating for {{ $site['title'] }}">Go</button>
                    </div>
                    @endauth
                </div>
            </article>
        @endforeach
    </main>
    <p id="empty" class="hidden pb-16 text-center text-slate-300">No sites match your filters.</p>

    {{-- Closing picture --}}
    @if ($f->count() >= 7)
        <section aria-label="Closing picture" class="scene mx-auto max-w-3xl px-6 pb-12">
            <x-mag.photo-card :image="$f[6]" variant="wide" />
        </section>
    @endif

    <footer class="mx-auto max-w-7xl px-6 pb-14 pt-4 text-center">
        <div class="mag-rule mx-auto mb-6" aria-hidden="true"></div>
        <p class="mag-title !text-center !text-2xl">Sels-Pitts</p>
        <p class="mt-2 text-sm text-slate-400">The AI Technology Exhibition &middot; Images generated by AI are labeled &middot; Ratings come from our members</p>
    </footer>

    {{-- News modal --}}
    <div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true" aria-labelledby="mTitle">
        <div class="card3d max-h-[85vh] w-full max-w-2xl overflow-y-auto rounded-2xl p-6">
            <div class="gold-banner"></div>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="mTitle" class="text-xl font-bold text-white"></h3>
                    <p class="mt-1 text-xs font-semibold text-amber-300">Sample content — not verified news</p>
                </div>
                <button id="mClose" type="button" class="rounded-lg px-3 py-1 text-slate-300 ring-1 ring-amber-400/30 hover:bg-[#1b2c6b]" aria-label="Close">✕</button>
            </div>
            <div id="mBody" class="mt-4 space-y-3"></div>
        </div>
    </div>

    <script>
    // Three stacked carousel windows. Each window slides to the next image in turn; an image is never
    // shown in two windows at once, and every image rotates through every window over time.
    (() => {
        const IMAGES = @json($gallery);
        const wins = [...document.querySelectorAll('.gwin')].map(w => ({ box: w.querySelector(".gbox"), current: null }));
        if (IMAGES.length < wins.length + 1 || !wins.length) return;
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const shuffle = a => { for (let i = a.length - 1; i > 0; i--) { const j = Math.floor(Math.random() * (i + 1)); [a[i], a[j]] = [a[j], a[i]]; } return a; };
        let queue = [];
        const showing = () => wins.map(w => w.current).filter(Boolean);
        const isAi = u => IMAGES.find(i => i.url === u).ai;
        function next() {
            if (!queue.length) queue = shuffle(IMAGES.map(i => i.url).filter(u => !showing().includes(u)));
            return queue.shift();
        }
        function slide(w, url) {
            const slideEl = document.createElement('div');
            slideEl.className = 'absolute inset-0';
            slideEl.style.transition = reduce ? 'none' : 'transform 900ms ease';
            slideEl.style.transform = w.current && !reduce ? 'translateX(100%)' : 'translateX(0)';
            const bg = new Image(); bg.src = url; bg.alt = ''; bg.setAttribute('aria-hidden', 'true');
            bg.className = 'absolute inset-0 h-full w-full scale-110 object-cover opacity-60 blur-xl';
            const img = new Image(); img.src = url; img.alt = 'AI generated artwork';
            img.className = 'relative h-full w-full object-contain';
            slideEl.append(bg, img);
            if (isAi(url)) {
                const tag = document.createElement('span');
                tag.textContent = 'AI Generated';
                tag.className = 'pointer-events-none absolute bottom-2 left-2 z-10 rounded-full bg-black/70 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-300';
                slideEl.append(tag);
            }
            const go = () => {
                w.box.append(slideEl);
                const old = [...w.box.children].filter(c => c !== slideEl);
                w.current = url;
                requestAnimationFrame(() => requestAnimationFrame(() => {
                    slideEl.style.transform = 'translateX(0)';
                    old.forEach(o => { o.style.transition = slideEl.style.transition; o.style.transform = 'translateX(-100%)'; setTimeout(() => o.remove(), reduce ? 0 : 1000); });
                }));
            };
            img.decode ? img.decode().then(go, go) : go();
        }
        wins.forEach(w => slide(w, next()));
        let turn = 0;
        setInterval(() => { slide(wins[turn % wins.length], next()); turn++; }, 3500);
    })();
    </script>
    <script>
    (() => {
        const SITES = @json($sites);
        const grid = document.getElementById('grid');
        const cards = [...grid.querySelectorAll('.card')];
        const AUTH = @json(auth()->check());
        const csrf = document.querySelector('meta[name=csrf-token]').content;
        const send = (method, body) => fetch(@json(route('ratings.store')), {
            method, headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: body ? JSON.stringify(body) : undefined,
        });
        const color = v => `hsl(${Math.round((v - 1) / 9 * 140)} 70% 62%)`; // red -> green
        const tier = v => v <= 2 ? ['💩', 'Total Turd'] : v <= 4 ? ['😐', 'Needs Work'] : v <= 6 ? ['🌱', 'Solid'] : v <= 8 ? ['🌷', 'Fresh Roses'] : ['🌹', 'Full Bloom'];

        function paint(card, pending = false) {
            const r = card.querySelector('.rate'), s = card.querySelector('.score');
            const v = +card.dataset.rating, [e, l] = tier(v);
            if (r) { r.value = v; r.style.setProperty('--c', color(v)); }
            const who = pending ? 'Your pick' : (+card.dataset.mine ? 'You' : 'Editor');
            s.textContent = `${who}: ${e} ${v}/10 · ${l}` + (pending ? ' · press Go to save' : '');
            s.style.color = color(v);
        }
        // Moving the slider (or tapping 🌹 / 💩) only previews. Nothing is saved until Go is pressed.
        function preview(card, v) {
            card.dataset.rating = v;
            paint(card, true);
            card.querySelector('.go').classList.remove('hidden');
        }
        async function setRating(card, v) {
            const go = card.querySelector('.go');
            const prev = { rating: card.dataset.rating, mine: card.dataset.mine };
            go.disabled = true; go.textContent = '…';
            try {
                const res = await send('POST', { site: card.dataset.key, score: v });
                if (res.status === 401 || res.status === 419) { location.href = @json(route('login')); return; }
                if (!res.ok) throw new Error();
                const d = await res.json();
                card.dataset.rating = v; card.dataset.mine = v;
                go.classList.add('hidden');
                paint(card); apply();
                card.querySelector('.score').textContent += ' ✓ saved';
                card.querySelector('.community').textContent = d.votes ? `Members: ${d.avg.toFixed(1)}/10 · ${d.votes} ${d.votes === 1 ? 'vote' : 'votes'}` : '';
            } catch (e) {
                card.dataset.rating = prev.rating; card.dataset.mine = prev.mine;
                paint(card, true);
                card.querySelector('.score').textContent = 'Could not save your rating. Press Go to try again.';
            } finally {
                go.disabled = false; go.textContent = 'Go';
            }
        }
        cards.forEach(card => {
            card.dataset.rating = +card.dataset.mine || card.dataset.default;
            const r = card.querySelector('.rate');
            if (r) {
                r.addEventListener('input', () => preview(card, +r.value));
                card.querySelector('.snap-hi').onclick = () => preview(card, 10);
                card.querySelector('.snap-lo').onclick = () => preview(card, 1);
                card.querySelector('.go').onclick = () => setRating(card, +r.value);
            }
            card.querySelector('.news').onclick = () => openNews(SITES[card.dataset.i]);
            paint(card);
        });

        // Filters
        let cat = '', type = '';
        const q = document.getElementById('q'), sort = document.getElementById('sort');
        function pills(id, attr, set) {
            document.querySelectorAll(`#${id} .pill`).forEach(b => b.onclick = () => {
                document.querySelectorAll(`#${id} .pill`).forEach(x => x.classList.toggle('on', x === b));
                set(b.dataset[attr]); apply();
            });
        }
        pills('cats', 'cat', v => cat = v);
        pills('types', 'type', v => type = v);

        function apply() {
            const term = q.value.trim().toLowerCase();
            const by = {
                featured: (a, b) => a.dataset.i - b.dataset.i,
                high: (a, b) => b.dataset.rating - a.dataset.rating || a.dataset.i - b.dataset.i,
                low: (a, b) => a.dataset.rating - b.dataset.rating || a.dataset.i - b.dataset.i,
                alpha: (a, b) => a.dataset.title.localeCompare(b.dataset.title),
            }[sort.value];
            let n = 0, sum = 0;
            cards.sort(by).forEach(card => {
                const show = (!cat || card.dataset.cat === cat) && (!type || card.dataset.type === type) && (!term || card.dataset.search.includes(term));
                card.style.display = show ? '' : 'none';
                if (show) { n++; sum += +card.dataset.rating; }
                grid.appendChild(card);
            });
            document.getElementById('count').textContent = `Showing ${n} of ${cards.length} sites`;
            document.getElementById('avg').textContent = n ? (sum / n).toFixed(1) + '/10 ' + tier(Math.round(sum / n))[0] : '–';
            document.getElementById('empty').classList.toggle('hidden', n > 0);
        }
        q.addEventListener('input', apply); sort.addEventListener('input', apply);
        const resetBtn = document.getElementById('reset');
        if (resetBtn) resetBtn.onclick = async () => {
            if (!confirm('Clear all of your ratings?')) return;
            const res = await send('DELETE');
            if (!res.ok) return;
            cards.forEach(c => { c.dataset.mine = ''; c.dataset.rating = c.dataset.default; c.querySelector('.go')?.classList.add('hidden'); paint(c); });
            apply();
        };

        // News modal (built with textContent so article text is never parsed as HTML)
        const modal = document.getElementById('modal');
        const el = (tag, cls, text) => { const e = document.createElement(tag); e.className = cls; if (text != null) e.textContent = text; return e; };
        function openNews(site) {
            document.getElementById('mTitle').textContent = site.title + ' — Recent News';
            const body = document.getElementById('mBody'); body.replaceChildren();
            site.articles.forEach(a => {
                const box = el('a', 'block rounded-xl bg-white p-4 text-black ring-1 ring-amber-400/60 hover:ring-2');
                box.href = a.url; box.target = '_blank'; box.rel = 'noopener';
                const meta = el('div', 'flex justify-between gap-2 text-xs text-black');
                meta.append(el('span', 'font-semibold', a.source), el('span', '', a.date));
                box.append(meta, el('h4', 'mt-1 font-semibold text-black', a.title + ' ↗'), el('p', 'mt-1 text-sm text-black', a.summary));
                body.append(box);
            });
            modal.classList.replace('hidden', 'flex');
        }
        const close = () => modal.classList.replace('flex', 'hidden');
        document.getElementById('mClose').onclick = close;
        modal.addEventListener('click', e => { if (e.target === modal) close(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

        apply();
    })();
    </script>
</body>
</html>
