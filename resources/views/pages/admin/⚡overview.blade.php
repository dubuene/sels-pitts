<?php

use App\Models\Article;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Overview')] class extends Component {
    #[Computed]
    public function stats(): array
    {
        $published = Article::where('status', 'published');

        return [
            ['key' => 'live', 'label' => 'Live now', 'icon' => 'bolt', 'value' => Article::live()->count(), 'tone' => '#6ee7b7'],
            ['key' => 'scheduled', 'label' => 'Scheduled', 'icon' => 'clock', 'value' => (clone $published)->where('publish_at', '>', now())->count(), 'tone' => '#7dd3fc'],
            ['key' => 'draft', 'label' => 'Drafts', 'icon' => 'pencil', 'value' => Article::where('status', '!=', 'published')->count(), 'tone' => '#cbd5e1'],
            ['key' => 'expiring', 'label' => 'Expiring in 7 days', 'icon' => 'hourglass', 'value' => Article::live()->whereBetween('expires_at', [now(), now()->addDays(7)])->count(), 'tone' => '#fcd34d'],
            ['key' => 'expired', 'label' => 'Expired', 'icon' => 'x', 'value' => (clone $published)->where('expires_at', '<=', now())->count(), 'tone' => '#fda4af'],
        ];
    }

    #[Computed]
    public function comingUp()
    {
        $events = collect();

        foreach (Article::where('status', 'published')->get() as $a) {
            if ($a->publish_at?->isFuture()) {
                $events->push(['at' => $a->publish_at, 'type' => 'Goes live', 'tone' => '#7dd3fc', 'article' => $a]);
            }
            if ($a->expires_at?->isFuture()) {
                $events->push(['at' => $a->expires_at, 'type' => 'Times out', 'tone' => '#fcd34d', 'article' => $a]);
            }
        }

        return $events->sortBy('at')->take(6)->values();
    }

    #[Computed]
    public function recent()
    {
        return Article::latest('updated_at')->take(6)->get();
    }

    #[Computed]
    public function greeting(): string
    {
        $h = now()->hour;

        return $h < 12 ? 'Good morning' : ($h < 18 ? 'Good afternoon' : 'Good evening');
    }

    #[Computed]
    public function sites(): array
    {
        $sites = collect(config('ai_sites'));

        return ['total' => $sites->count(), 'categories' => $sites->pluck('category')->unique()->count(), 'avg' => round($sites->avg('rating'), 1)];
    }
}; ?>

<div class="space-y-8">
    {{-- Hero --}}
    <section class="panel">
        <div class="panel-pad flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between" style="padding-top:2rem;padding-bottom:2rem">
            <div>
                <p class="eyebrow">{{ now()->format('l, F j') }}</p>
                <h1 class="serif mt-2 text-4xl font-bold leading-tight text-white">
                    {{ $this->greeting }}, <span class="gold-text">{{ str(auth()->user()->name)->before(' ') }}</span>.
                </h1>
                <p class="mt-2 max-w-xl text-[#a8b4d8]">
                    @if ($this->stats[0]['value'])
                        {{ $this->stats[0]['value'] }} {{ str('article')->plural($this->stats[0]['value']) }} live on the exhibition right now.
                    @else
                        Nothing is live yet. Time to write something worth reading.
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.articles.create') }}" wire:navigate class="btn btn-gold"><x-admin.icon name="plus" class="size-4" /> Write an article</a>
                <a href="{{ route('admin.articles') }}" wire:navigate class="btn btn-ghost">Manage articles</a>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ($this->stats as $s)
            <a href="{{ route('admin.articles', ['filter' => $s['key'] === 'expiring' ? 'live' : $s['key']]) }}" wire:navigate class="panel group block transition hover:-translate-y-0.5">
                <div class="px-4 pb-4 pt-5">
                    <div class="flex items-center justify-between" style="color: {{ $s['tone'] }}">
                        <x-admin.icon :name="$s['icon']" class="size-5" />
                        <span class="size-2 rounded-full" style="background: {{ $s['tone'] }}; box-shadow: 0 0 12px {{ $s['tone'] }}"></span>
                    </div>
                    <p class="serif mt-3 text-4xl font-bold text-white">{{ $s['value'] }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-[#8f9cc6]">{{ $s['label'] }}</p>
                </div>
            </a>
        @endforeach
    </section>

    <div class="grid gap-6 lg:grid-cols-5">
        {{-- Coming up --}}
        <section class="panel lg:col-span-2">
            <div class="panel-pad">
                <h2 class="panel-title">Coming up</h2>
                @forelse ($this->comingUp as $e)
                    <a href="{{ route('admin.articles.edit', $e['article']) }}" wire:navigate class="mt-4 flex gap-3 rounded-xl p-2 transition hover:bg-white/5">
                        <span class="mt-1.5 size-2.5 shrink-0 rounded-full" style="background: {{ $e['tone'] }}; box-shadow: 0 0 10px {{ $e['tone'] }}"></span>
                        <span class="min-w-0">
                            <span class="block text-[.7rem] font-bold uppercase tracking-wider" style="color: {{ $e['tone'] }}">{{ $e['type'] }} · {{ $e['at']->diffForHumans() }}</span>
                            <span class="block truncate font-semibold text-white">{{ $e['article']->title }}</span>
                            <span class="block text-xs text-[#7d8bb5]">{{ $e['at']->format('M j, Y · g:i A') }}</span>
                        </span>
                    </a>
                @empty
                    <p class="mt-4 text-sm text-[#8f9cc6]">Nothing scheduled. Set a publish or expiry time on an article and it shows up here.</p>
                @endforelse
            </div>
        </section>

        {{-- Recent --}}
        <section class="panel lg:col-span-3">
            <div class="panel-pad">
                <div class="flex items-center justify-between">
                    <h2 class="panel-title">Recently edited</h2>
                    <a href="{{ route('admin.articles') }}" wire:navigate class="text-xs font-semibold text-[#f5d76e] hover:underline">All articles →</a>
                </div>
                @forelse ($this->recent as $a)
                    <a href="{{ route('admin.articles.edit', $a) }}" wire:navigate class="mt-3 flex items-center justify-between gap-4 rounded-xl p-2.5 transition hover:bg-white/5">
                        <span class="min-w-0">
                            <span class="block truncate font-semibold text-white">{{ $a->title }}</span>
                            <span class="block text-xs text-[#7d8bb5]">{{ $a->topic }} · edited {{ $a->updated_at->diffForHumans() }}</span>
                        </span>
                        <span class="pill pill-{{ $a->state() }}">{{ $a->state() }}</span>
                    </a>
                @empty
                    <p class="mt-4 text-sm text-[#8f9cc6]">No articles yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Exhibition snapshot --}}
    <section class="panel">
        <div class="panel-pad flex flex-wrap items-center justify-between gap-6">
            <div>
                <h2 class="panel-title">The exhibition</h2>
                <p class="mt-2 text-sm text-[#a8b4d8]">The cards on the public page. Edit the list in <span class="font-mono text-[#f5d76e]">config/ai_sites.php</span>.</p>
            </div>
            <dl class="flex gap-8">
                <div><dt class="eyebrow !text-[#8f9cc6]">Sites</dt><dd class="serif text-3xl font-bold text-white">{{ $this->sites['total'] }}</dd></div>
                <div><dt class="eyebrow !text-[#8f9cc6]">Categories</dt><dd class="serif text-3xl font-bold text-white">{{ $this->sites['categories'] }}</dd></div>
                <div><dt class="eyebrow !text-[#8f9cc6]">Avg preset</dt><dd class="serif text-3xl font-bold text-white">{{ $this->sites['avg'] }}</dd></div>
            </dl>
        </div>
    </section>
</div>
