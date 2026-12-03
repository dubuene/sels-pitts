<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
    <style>
        body.adm {
            color: #e2e8f0;
            background:
                radial-gradient(1100px 560px at 12% -8%, rgba(46, 76, 190, .38), transparent 62%),
                radial-gradient(800px 460px at 100% 0%, rgba(212, 175, 55, .09), transparent 58%),
                linear-gradient(180deg, #0a1740 0%, #050b24 100%) fixed;
        }
        body.adm::before {
            content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background-image: linear-gradient(rgba(255,255,255,.028) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.028) 1px, transparent 1px);
            background-size: 38px 38px; -webkit-mask-image: linear-gradient(180deg, #000, transparent 75%); mask-image: linear-gradient(180deg, #000, transparent 75%);
        }
        .adm .serif { font-family: Georgia, 'Iowan Old Style', 'Palatino Linotype', serif; }
        .adm .gold-text { background: linear-gradient(180deg, #fff1b8, #d4af37 75%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .adm .eyebrow { font-size: .68rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: #d4af37; }

        .adm .panel { position: relative; overflow: hidden; border-radius: 1rem; border: 1px solid rgba(255,255,255,.07);
            background: linear-gradient(160deg, #16275f 0%, #0e1b4a 60%, #0a1438 100%);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.12), 0 14px 34px rgba(0,0,0,.42); }
        .adm .panel::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 3px;
            background: linear-gradient(90deg, #8a6a14, #f5d76e 30%, #d4af37 55%, #f5d76e 80%, #8a6a14); }
        .adm .panel-pad { padding: 1.4rem 1.5rem 1.5rem; }
        .adm .panel-title { font-size: .72rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; color: #fcd34d; }

        .adm .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border-radius: .7rem; padding: .62rem 1.05rem; font-size: .85rem; font-weight: 700; cursor: pointer; transition: .15s; border: 1px solid transparent; white-space: nowrap; }
        .adm .btn-gold { color: #1a1405; background: linear-gradient(180deg, #fbe28a, #d4af37 55%, #b8901f); box-shadow: 0 6px 16px rgba(212,175,55,.28), inset 0 1px 0 rgba(255,255,255,.5); }
        .adm .btn-gold:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .adm .btn-ghost { color: #e2e8f0; background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.14); }
        .adm .btn-ghost:hover { border-color: #d4af37; color: #fff; background: rgba(212,175,55,.08); }
        .adm .btn-danger { color: #fecaca; background: rgba(239,68,68,.08); border-color: rgba(239,68,68,.35); }
        .adm .btn-danger:hover { background: rgba(239,68,68,.18); }
        .adm .btn-sm { padding: .4rem .7rem; font-size: .75rem; border-radius: .55rem; }

        .adm .lbl { display: block; margin-bottom: .4rem; font-size: .68rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #a8b4d8; }
        .adm .inp { width: 100%; border-radius: .7rem; border: 1px solid rgba(212,175,55,.22); background: #08112f; color: #f1f5f9; padding: .65rem .85rem; font-size: .92rem; outline: none; transition: .15s; color-scheme: dark; }
        .adm .inp::placeholder { color: #5f6c96; }
        .adm .inp:focus { border-color: #f5d76e; box-shadow: 0 0 0 3px rgba(245,215,110,.16); }
        .adm .err { margin-top: .35rem; font-size: .78rem; color: #fca5a5; }
        .adm .hint { margin-top: .35rem; font-size: .75rem; color: #7d8bb5; }

        .adm .nav-item { position: relative; display: flex; align-items: center; gap: .8rem; border-radius: .75rem; padding: .7rem .95rem; font-size: .92rem; font-weight: 600; color: #b9c4e6; transition: .15s; }
        .adm .nav-item:hover { color: #fff; background: rgba(255,255,255,.05); }
        .adm .nav-item.on { color: #fff; background: linear-gradient(90deg, rgba(212,175,55,.2), rgba(212,175,55,.04)); box-shadow: inset 0 0 0 1px rgba(212,175,55,.22); }
        .adm .nav-item.on::before { content: ""; position: absolute; left: -1px; top: 18%; bottom: 18%; width: 3px; border-radius: 3px; background: linear-gradient(180deg, #fde68a, #d4af37); }
        .adm .nav-item.on svg { color: #f5d76e; }

        .adm .pill { display: inline-flex; align-items: center; gap: .35rem; border-radius: 9999px; padding: .2rem .65rem; font-size: .68rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; border: 1px solid; }
        .adm .pill::before { content: ""; width: .42rem; height: .42rem; border-radius: 50%; background: currentColor; }
        .adm .pill-live { color: #6ee7b7; background: rgba(16,185,129,.12); border-color: rgba(16,185,129,.4); }
        .adm .pill-scheduled { color: #7dd3fc; background: rgba(14,165,233,.12); border-color: rgba(14,165,233,.4); }
        .adm .pill-draft { color: #cbd5e1; background: rgba(148,163,184,.1); border-color: rgba(148,163,184,.35); }
        .adm .pill-expired { color: #fda4af; background: rgba(244,63,94,.1); border-color: rgba(244,63,94,.38); }
        .adm .pill-trash { color: #fdba74; background: rgba(249,115,22,.1); border-color: rgba(249,115,22,.38); }

        .adm .paper { background: #fff; color: #000; border-radius: 1rem; }
        .adm .prose-art p { margin: 0 0 .75rem; line-height: 1.65; }
        .adm .prose-art h2 { font-size: 1.25rem; font-weight: 700; margin: 1rem 0 .5rem; }
        .adm .prose-art h3 { font-size: 1.05rem; font-weight: 700; margin: .9rem 0 .4rem; }
        .adm .prose-art ul { list-style: disc; padding-left: 1.4rem; margin: 0 0 .75rem; }
        .adm .prose-art ol { list-style: decimal; padding-left: 1.4rem; margin: 0 0 .75rem; }
        .adm .prose-art a { text-decoration: underline; color: #1d4ed8; }
        .adm .prose-art blockquote { border-left: 3px solid #d4af37; padding-left: .9rem; margin: 0 0 .75rem; font-style: italic; }
    </style>
</head>
<body class="adm min-h-screen antialiased" x-data="{ nav: false }" @keydown.escape.window="nav = false">
    {{-- Mobile bar --}}
    <div class="sticky top-0 z-40 flex items-center justify-between border-b border-white/10 bg-[#0a1740]/90 px-4 py-3 backdrop-blur lg:hidden">
        <a href="{{ route('dashboard') }}" class="serif text-xl font-bold gold-text">Sels-Pitts <span class="eyebrow ml-1 align-middle">Studio</span></a>
        <button type="button" class="btn btn-ghost btn-sm" @click="nav = true" aria-label="Open menu"><x-admin.icon name="menu" /></button>
    </div>

    <div x-show="nav" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-black/60 lg:hidden" @click="nav = false"></div>

    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-white/10 bg-gradient-to-b from-[#0c1a4b] to-[#060d2b] p-5 transition-transform duration-200 lg:translate-x-0"
           :class="{ '!translate-x-0': nav }">
        <div class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#8a6a14] via-[#f5d76e] to-[#8a6a14]"></div>

        <div class="flex items-start justify-between">
            <a href="{{ route('dashboard') }}" class="block">
                <span class="serif block text-3xl font-bold leading-none gold-text">Sels-Pitts</span>
                <span class="eyebrow mt-2 block">Editorial Studio</span>
            </a>
            <div class="lg:hidden"><button type="button" class="btn btn-ghost btn-sm" @click="nav = false" aria-label="Close menu"><x-admin.icon name="x" class="size-4" /></button></div>
        </div>

        <nav class="mt-9 space-y-1.5" aria-label="Dashboard">
            <a href="{{ route('dashboard') }}" wire:navigate class="nav-item {{ request()->routeIs('dashboard') ? 'on' : '' }}"><x-admin.icon name="home" /> Overview</a>
            <a href="{{ route('admin.articles') }}" wire:navigate class="nav-item {{ request()->routeIs('admin.articles') ? 'on' : '' }}"><x-admin.icon name="doc" /> Articles</a>
            <a href="{{ route('admin.articles.create') }}" wire:navigate class="nav-item {{ request()->routeIs('admin.articles.create', 'admin.articles.edit') ? 'on' : '' }}"><x-admin.icon name="pencil" /> Write</a>
            <a href="{{ route('admin.gallery') }}" wire:navigate class="nav-item {{ request()->routeIs('admin.gallery') ? 'on' : '' }}"><x-admin.icon name="image" /> Gallery</a>
        </nav>

        <div class="mt-8 border-t border-white/10 pt-5">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="nav-item"><x-admin.icon name="external" /> View live site</a>
            <a href="{{ route('profile.edit') }}" class="nav-item"><x-admin.icon name="cog" /> Account settings</a>
        </div>

        <div class="mt-auto rounded-2xl border border-white/10 bg-white/[.04] p-3.5">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-b from-[#fbe28a] to-[#b8901f] text-sm font-extrabold text-[#1a1405] shadow-lg">{{ auth()->user()->initials() }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                    <p class="eyebrow !text-[.6rem]">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm w-full" data-test="logout-button"><x-admin.icon name="logout" class="size-4" /> Log out</button>
            </form>
        </div>
    </aside>

    <div class="relative z-10 lg:pl-72">
        <main class="mx-auto max-w-6xl px-5 py-8 lg:px-10 lg:py-10">
            {{ $slot }}
        </main>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>
