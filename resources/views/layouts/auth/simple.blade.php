<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        <style>
            body.auth-sels {
                color: #e2e8f0;
                background:
                    radial-gradient(1000px 520px at 15% -10%, rgba(46, 76, 190, .4), transparent 62%),
                    radial-gradient(760px 420px at 100% 0%, rgba(212, 175, 55, .1), transparent 58%),
                    linear-gradient(180deg, #0a1740 0%, #050b24 100%) fixed;
            }
            .auth-card { position: relative; overflow: hidden; border-radius: 1.1rem; border: 1px solid rgba(255,255,255,.08);
                background: linear-gradient(160deg, #16275f 0%, #0e1b4a 60%, #0a1438 100%); padding: 2rem 1.75rem 1.75rem;
                box-shadow: inset 0 1px 0 rgba(255,255,255,.12), 0 20px 50px rgba(0,0,0,.5); }
            .auth-card::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 4px;
                background: linear-gradient(90deg, #8a6a14, #f5d76e 30%, #d4af37 55%, #f5d76e 80%, #8a6a14); }
            .auth-card button[type=submit] { background: linear-gradient(180deg, #fbe28a, #d4af37 55%, #b8901f) !important; color: #1a1405 !important; border-color: transparent !important; font-weight: 700; box-shadow: 0 6px 16px rgba(212,175,55,.28); }
            .auth-card a { color: #f5d76e; }
            .auth-card [data-flux-input] input, .auth-card input { background: #08112f; }
        </style>
    </head>
    <body class="auth-sels min-h-screen antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-7 p-6 md:p-10">
            <a href="{{ route('home') }}" class="text-center">
                <span class="block text-5xl font-bold leading-none" style="font-family: Georgia, 'Iowan Old Style', 'Palatino Linotype', serif; background: linear-gradient(180deg, #fff1b8, #d4af37 75%); -webkit-background-clip: text; background-clip: text; color: transparent;">Sels-Pitts</span>
                <span class="mt-2 block text-[.68rem] font-bold uppercase tracking-[.2em] text-[#d4af37]">AI Technology Exhibition</span>
            </a>

            <div class="auth-card dark w-full max-w-sm">
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
