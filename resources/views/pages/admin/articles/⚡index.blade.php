<?php

use App\Models\Article;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::admin')] #[Title('Articles')] class extends Component {
    use WithPagination;

    /** Must match the page size used on the public exhibition page. */
    public const PUBLIC_PAGE_SIZE = Article::PUBLIC_PER_PAGE;

    #[Url(as: 'filter')]
    public string $filter = 'all';

    #[Url(as: 'q')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    #[Computed]
    public function counts(): array
    {
        $pub = fn () => Article::where('status', 'published');

        return [
            'all' => Article::count(),
            'live' => Article::live()->count(),
            'scheduled' => $pub()->where('publish_at', '>', now())->count(),
            'draft' => Article::where('status', '!=', 'published')->count(),
            'expired' => $pub()->where('expires_at', '<=', now())->count(),
            'trash' => Article::onlyTrashed()->count(),
        ];
    }

    /** Position of each live article on the public page (1 = first). */
    #[Computed]
    public function positions(): array
    {
        return Article::live()->pluck('id')->flip()->map(fn ($i) => $i + 1)->all();
    }

    #[Computed]
    public function articles()
    {
        $q = match ($this->filter) {
            'live' => Article::live(),
            'scheduled' => Article::where('status', 'published')->where('publish_at', '>', now())->orderBy('publish_at'),
            'draft' => Article::where('status', '!=', 'published')->newestFirst(),
            'expired' => Article::where('status', 'published')->where('expires_at', '<=', now())->latest('expires_at'),
            'trash' => Article::onlyTrashed()->latest('deleted_at'),
            default => Article::newestFirst(),
        };

        if (filled($this->search)) {
            $term = '%'.str_replace(['%', '_'], ['\%', '\_'], trim($this->search)).'%';
            $q->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('topic', 'like', $term)->orWhere('body', 'like', $term));
        }

        return $q->paginate(10);
    }

    public function togglePublish(int $id): void
    {
        $a = Article::findOrFail($id);
        $a->update(['status' => $a->status === 'published' ? 'draft' : 'published']);
        Flux::toast(variant: 'success', text: $a->status === 'published' ? 'Published.' : 'Moved back to drafts.');
    }

    public function delete(int $id): void
    {
        Article::findOrFail($id)->delete();
        Flux::toast(text: 'Moved to trash. You can restore it from the Trash tab.');
    }

    public function restore(int $id): void
    {
        Article::onlyTrashed()->findOrFail($id)->restore();
        Flux::toast(variant: 'success', text: 'Restored.');
    }

    public function destroy(int $id): void
    {
        Article::onlyTrashed()->findOrFail($id)->forceDelete();
        Flux::toast(text: 'Deleted permanently.');
    }
}; ?>

<div class="space-y-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Library</p>
            <h1 class="serif mt-1 text-4xl font-bold text-white">Articles</h1>
            <p class="mt-2 max-w-2xl text-sm text-[#a8b4d8]">
                The public page shows the newest live articles first, {{ self::PUBLIC_PAGE_SIZE }} per page.
                <span class="font-semibold text-[#f5d76e]">#</span> is each article's place in that order.
            </p>
        </div>
        <a href="{{ route('admin.articles.create') }}" wire:navigate class="btn btn-gold"><x-admin.icon name="plus" class="size-4" /> Write an article</a>
    </header>

    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-2" role="tablist">
            @foreach (['all' => 'All', 'live' => 'Live (public order)', 'scheduled' => 'Scheduled', 'draft' => 'Drafts', 'expired' => 'Expired', 'trash' => 'Trash'] as $key => $label)
                <button type="button" wire:click="setFilter('{{ $key }}')" role="tab" aria-selected="{{ $filter === $key ? 'true' : 'false' }}"
                    class="btn btn-sm {{ $filter === $key ? 'btn-gold' : 'btn-ghost' }}">
                    {{ $label }} <span class="opacity-70">{{ $this->counts[$key] }}</span>
                </button>
            @endforeach
        </div>
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search title, topic or text…" class="inp lg:max-w-xs" aria-label="Search articles">
    </div>

    <div class="panel">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[56rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 text-[.68rem] font-bold uppercase tracking-[.14em] text-[#a8b4d8]">
                        <th scope="col" class="w-20 px-5 pb-3 pt-6">#</th>
                        <th scope="col" class="px-3 pb-3 pt-6">Article</th>
                        <th scope="col" class="px-3 pb-3 pt-6">Status</th>
                        <th scope="col" class="px-3 pb-3 pt-6">Sorted by</th>
                        <th scope="col" class="px-3 pb-3 pt-6">Times out</th>
                        <th scope="col" class="px-3 pb-3 pt-6">On the page</th>
                        <th scope="col" class="px-5 pb-3 pt-6 text-right"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->articles as $a)
                        @php
                            $state = $a->trashed() ? 'trash' : $a->state();
                            $pos = $this->positions[$a->id] ?? null;
                            $sortDate = $a->publish_at ?? $a->created_at;
                        @endphp

                        @if ($pos && $pos > 1 && ($pos - 1) % self::PUBLIC_PAGE_SIZE === 0 && in_array($filter, ['all', 'live'], true))
                            <tr aria-hidden="true">
                                <td colspan="7" class="border-y border-[#d4af37]/30 bg-[#d4af37]/[.07] px-5 py-1.5 text-center text-[.68rem] font-bold uppercase tracking-[.2em] text-[#f5d76e]">
                                    Public page {{ intdiv($pos - 1, self::PUBLIC_PAGE_SIZE) + 1 }} starts here
                                </td>
                            </tr>
                        @endif

                        <tr class="border-b border-white/[.06] transition hover:bg-white/[.04]" wire:key="row-{{ $a->id }}">
                            <td class="px-5 py-4 align-top">
                                @if ($pos)
                                    <span class="inline-flex size-9 items-center justify-center rounded-full bg-gradient-to-b from-[#fbe28a] to-[#b8901f] text-sm font-extrabold text-[#1a1405] shadow" title="Position {{ $pos }} on the public page">{{ $pos }}</span>
                                    <span class="mt-1 block text-[.65rem] font-semibold uppercase tracking-wider text-[#8f9cc6]">Page {{ intdiv($pos - 1, self::PUBLIC_PAGE_SIZE) + 1 }}</span>
                                @else
                                    <span class="text-[#5f6c96]" title="Not shown on the public page right now">—</span>
                                @endif
                            </td>
                            <td class="max-w-md px-3 py-4 align-top">
                                @if ($a->trashed())
                                    <span class="serif block text-base font-bold text-white">{{ $a->title }}</span>
                                @else
                                    <a href="{{ route('admin.articles.edit', $a) }}" wire:navigate class="serif block text-base font-bold leading-snug text-white hover:text-[#f5d76e]">{{ $a->title }}</a>
                                @endif
                                <span class="mt-0.5 block text-[.68rem] font-bold uppercase tracking-wider text-[#8f9cc6]">{{ $a->topic }}</span>
                                <span class="mt-1 line-clamp-1 block text-xs text-[#7d8bb5]">{{ $a->excerpt(110) }}</span>
                            </td>
                            <td class="px-3 py-4 align-top"><span class="pill pill-{{ $state }}">{{ $state }}</span></td>
                            <td class="whitespace-nowrap px-3 py-4 align-top">
                                <span class="block font-semibold text-slate-100">{{ $sortDate->format('M j, Y') }}</span>
                                <span class="block text-xs text-[#7d8bb5]">{{ $sortDate->format('g:i A') }} · {{ $a->publish_at ? 'go-live' : 'created' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 align-top">
                                @if ($a->expires_at)
                                    <span class="block font-semibold {{ $state === 'expired' ? 'text-[#fda4af]' : 'text-slate-100' }}">{{ $a->expires_at->format('M j, Y') }}</span>
                                    <span class="block text-xs text-[#7d8bb5]">{{ $a->expires_at->format('g:i A') }}</span>
                                @else
                                    <span class="text-[#5f6c96]">Never</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 align-top text-[#a8b4d8]">
                                @if (! $pos)
                                    <span class="text-[#5f6c96]">—</span>
                                @elseif (($pos - 1) % self::PUBLIC_PAGE_SIZE === 0)
                                    <span class="font-bold text-[#f5d76e]">Cover story</span>
                                @else
                                    Story
                                @endif
                            </td>
                            <td class="px-5 py-4 align-top">
                                <div class="flex justify-end gap-1.5">
                                    @if ($a->trashed())
                                        <button type="button" wire:click="restore({{ $a->id }})" class="btn btn-ghost btn-sm"><x-admin.icon name="undo" class="size-4" /> Restore</button>
                                        <button type="button" wire:click="destroy({{ $a->id }})" wire:confirm="Delete this article permanently? This cannot be undone." class="btn btn-danger btn-sm" aria-label="Delete forever"><x-admin.icon name="trash" class="size-4" /></button>
                                    @else
                                        <a href="{{ route('admin.articles.edit', $a) }}" wire:navigate class="btn btn-ghost btn-sm" aria-label="Edit {{ $a->title }}" title="Edit"><x-admin.icon name="pencil" class="size-4" /></a>
                                        <button type="button" wire:click="togglePublish({{ $a->id }})" class="btn btn-ghost btn-sm" title="{{ $a->status === 'published' ? 'Unpublish' : 'Publish' }}" aria-label="{{ $a->status === 'published' ? 'Unpublish' : 'Publish' }} {{ $a->title }}">
                                            <x-admin.icon :name="$a->status === 'published' ? 'undo' : 'check'" class="size-4" />
                                        </button>
                                        <button type="button" wire:click="delete({{ $a->id }})" wire:confirm="Move this article to the trash?" class="btn btn-danger btn-sm" aria-label="Move {{ $a->title }} to trash" title="Move to trash"><x-admin.icon name="trash" class="size-4" /></button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <x-admin.icon name="sparkle" class="mx-auto size-8 text-[#d4af37]" />
                                <p class="serif mt-3 text-2xl font-bold text-white">{{ filled($search) ? 'Nothing matches that search' : 'No articles here yet' }}</p>
                                <p class="mt-1 text-sm text-[#a8b4d8]">{{ filled($search) ? 'Try a different word, or clear the filter.' : 'Start with a blank page.' }}</p>
                                <a href="{{ route('admin.articles.create') }}" wire:navigate class="btn btn-gold mt-5">Write an article</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-xs text-[#7d8bb5]">A dash means the article is not on the public page right now (draft, scheduled, expired or trashed).</p>

    <div>{{ $this->articles->links() }}</div>
</div>
