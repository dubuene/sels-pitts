<?php

use App\Models\Article;
use App\Support\CleanHtml;
use Flux\Flux;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Write')] class extends Component {
    public ?Article $article = null;

    public string $title = '';
    public string $slug = '';
    public string $topic = '';
    public string $site = '';
    public string $body = '';
    public string $status = 'draft';
    public string $publishAt = '';
    public string $expiresAt = '';
    public string $note = '';
    public array $sources = [];
    public bool $slugTouched = false;

    public function mount(?Article $article = null): void
    {
        $this->article = $article?->exists ? $article : null;

        if ($this->article) {
            $a = $this->article;
            $this->title = $a->title;
            $this->slug = $a->slug;
            $this->slugTouched = true;
            $this->topic = $a->topic;
            $this->site = (string) $a->site;
            $this->body = $a->body;
            $this->status = $a->status ?: 'draft';
            $this->publishAt = $a->publish_at?->format('Y-m-d\TH:i') ?? '';
            $this->expiresAt = $a->expires_at?->format('Y-m-d\TH:i') ?? '';
            $this->note = (string) $a->note;
            $this->sources = $a->sources ?? [];
        }

        if ($this->sources === []) {
            $this->sources = [['label' => '', 'url' => '']];
        }
    }

    #[Computed]
    public function topics(): array
    {
        return collect(config('ai_sites'))->pluck('category')->unique()->sort()->values()->all();
    }

    #[Computed]
    public function siteNames(): array
    {
        return collect(config('ai_sites'))->pluck('title')->sort()->values()->all();
    }

    public function updatedTitle(): void
    {
        if (! $this->slugTouched) {
            $this->slug = Str::slug($this->title);
        }
    }

    public function updatedSlug(): void
    {
        $this->slugTouched = true;
    }

    public function addSource(): void
    {
        $this->sources[] = ['label' => '', 'url' => ''];
    }

    public function removeSource(int $i): void
    {
        unset($this->sources[$i]);
        $this->sources = array_values($this->sources) ?: [['label' => '', 'url' => '']];
    }

    public function expireIn(int $days): void
    {
        $from = filled($this->publishAt) && Carbon::parse($this->publishAt)->isFuture() ? Carbon::parse($this->publishAt) : now();
        $this->expiresAt = $from->copy()->addDays($days)->format('Y-m-d\TH:i');
    }

    public function clearExpiry(): void
    {
        $this->expiresAt = '';
    }

    public function save(string $as = ''): void
    {
        if (in_array($as, ['draft', 'published'], true)) {
            $this->status = $as;
        }

        $this->sources = collect($this->sources)
            ->map(fn ($s) => ['label' => trim($s['label'] ?? ''), 'url' => trim($s['url'] ?? '')])
            ->filter(fn ($s) => $s['label'] !== '' || $s['url'] !== '')
            ->values()->all();

        $this->body = CleanHtml::clean($this->body);

        $data = $this->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'alpha_dash', 'max:180', Rule::unique('articles', 'slug')->ignore($this->article?->id)],
            'topic' => ['required', Rule::in($this->topics)],
            'site' => ['nullable', Rule::in($this->siteNames)],
            'body' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'publishAt' => ['nullable', 'date'],
            'expiresAt' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
            'sources.*.label' => ['required', 'string', 'max:80'],
            'sources.*.url' => ['required', 'url:http,https', 'max:500'],
        ], [
            'body.required' => 'The article needs some text.',
            'sources.*.label.required' => 'Give each source a label.',
            'sources.*.url.required' => 'Each source needs an address.',
            'sources.*.url.url' => 'Source addresses must start with http:// or https://',
        ]);

        if (filled($data['publishAt']) && filled($data['expiresAt']) && Carbon::parse($data['expiresAt'])->lte(Carbon::parse($data['publishAt']))) {
            $this->addError('expiresAt', 'The time-out must be after the publish time.');

            return;
        }

        $payload = [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'topic' => $data['topic'],
            'site' => $data['site'] ?: null,
            'body' => $data['body'],
            'sources' => $this->sources,
            'status' => $data['status'],
            'publish_at' => filled($data['publishAt']) ? Carbon::parse($data['publishAt']) : null,
            'expires_at' => filled($data['expiresAt']) ? Carbon::parse($data['expiresAt']) : null,
            'note' => $data['note'] ?: null,
        ];

        if ($this->article) {
            $this->article->update($payload);
            Flux::toast(variant: 'success', text: 'Saved.');

            return;
        }

        $article = Article::create($payload + ['user_id' => Auth::id()]);
        session()->flash('saved', 'Article created.');
        $this->redirectRoute('admin.articles.edit', $article, navigate: true);
    }

    #[Computed]
    public function primaryLabel(): string
    {
        $future = filled($this->publishAt) && Carbon::parse($this->publishAt)->isFuture();

        return match (true) {
            $this->article && $this->status === 'published' => 'Save changes',
            $future => 'Schedule',
            default => 'Publish',
        };
    }
}; ?>

<div class="space-y-6"
     x-data="{
        html: $wire.body,
        init() {
            this.$refs.ed.innerHTML = this.html;
            try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}
        },
        cmd(c, v = null) { this.$refs.ed.focus(); document.execCommand(c, false, v); this.sync(); },
        link() { const u = prompt('Link address (https://…)'); if (u) this.cmd('createLink', u); },
        sync() { this.html = this.$refs.ed.innerHTML; $wire.body = this.html; },
     }">

    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.articles') }}" wire:navigate class="eyebrow hover:underline">← Articles</a>
            <h1 class="serif mt-1 text-4xl font-bold text-white">{{ $article ? 'Edit article' : 'New article' }}</h1>
        </div>
        @if ($article)
            <span class="pill pill-{{ $article->state() }}">{{ $article->state() }}</span>
        @endif
    </header>

    @if (session('saved'))
        <div class="panel"><div class="px-5 py-3 text-sm font-semibold text-[#6ee7b7]">{{ session('saved') }}</div></div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-400/40 bg-rose-500/10 px-5 py-3 text-sm text-rose-200" role="alert">
            Please fix the highlighted fields and save again.
        </div>
    @endif

    <form wire:submit.prevent="save" class="grid gap-6 lg:grid-cols-3">
        {{-- Main column --}}
        <div class="space-y-6 lg:col-span-2">
            <section class="panel"><div class="panel-pad space-y-5" style="padding-top:1.7rem">
                <div>
                    <label class="lbl" for="title">Title</label>
                    <input id="title" type="text" wire:model.live.debounce.250ms="title" class="inp serif !text-xl !font-bold" placeholder="A headline worth clicking" autofocus>
                    @error('title') <p class="err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="lbl" for="slug">Web address</label>
                    <div class="flex items-center gap-2">
                        <span class="hidden text-sm text-[#7d8bb5] sm:inline">/articles/</span>
                        <input id="slug" type="text" wire:model.live="slug" class="inp font-mono !text-sm" placeholder="auto-from-title">
                    </div>
                    @error('slug') <p class="err">{{ $message }}</p> @enderror
                </div>
            </div></section>

            <section class="panel"><div class="panel-pad" style="padding-top:1.7rem">
                <label class="lbl" for="editor">Article</label>
                <div class="overflow-hidden rounded-xl border border-[#d4af37]/30">
                    <div class="flex flex-wrap gap-1.5 border-b border-white/10 bg-[#08112f] p-2" role="toolbar" aria-label="Formatting">
                        <button type="button" class="btn btn-ghost btn-sm font-black" @click="cmd('bold')" title="Bold" aria-label="Bold">B</button>
                        <button type="button" class="btn btn-ghost btn-sm italic" @click="cmd('italic')" title="Italic" aria-label="Italic">I</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="cmd('formatBlock', 'h2')" title="Heading">H2</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="cmd('formatBlock', 'h3')" title="Subheading">H3</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="cmd('formatBlock', 'p')" title="Paragraph">¶</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="cmd('insertUnorderedList')" title="Bulleted list">• List</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="cmd('insertOrderedList')" title="Numbered list">1. List</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="cmd('formatBlock', 'blockquote')" title="Quote">“ Quote</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="link()" title="Add link">Link</button>
                        <button type="button" class="btn btn-ghost btn-sm" @click="cmd('removeFormat')" title="Clear formatting">Clear</button>
                    </div>
                    <div wire:ignore>
                        <div id="editor" x-ref="ed" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Article text"
                             class="paper prose-art !rounded-none min-h-[22rem] px-6 py-5 text-[.98rem] outline-none"
                             @input="sync()" @blur="sync()"
                             @paste.prevent="document.execCommand('insertText', false, $event.clipboardData.getData('text/plain'))"></div>
                    </div>
                </div>
                @error('body') <p class="err">{{ $message }}</p> @enderror
                <p class="hint">Paste is plain text on purpose. Use the toolbar to format. Scripts, styles and anything else unusual are stripped when you save.</p>
            </div></section>

            <section class="panel"><div class="panel-pad space-y-4" style="padding-top:1.7rem">
                <div class="flex items-center justify-between">
                    <h2 class="panel-title">Sources</h2>
                    <button type="button" wire:click="addSource" class="btn btn-ghost btn-sm"><x-admin.icon name="plus" class="size-4" /> Add source</button>
                </div>
                @foreach ($sources as $i => $s)
                    <div class="grid gap-3 sm:grid-cols-[1fr_1.4fr_auto]" wire:key="src-{{ $i }}">
                        <div>
                            <input type="text" wire:model="sources.{{ $i }}.label" class="inp" placeholder="Label, e.g. Leonardo.Ai news" aria-label="Source label {{ $i + 1 }}">
                            @error("sources.$i.label") <p class="err">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <input type="url" wire:model="sources.{{ $i }}.url" class="inp" placeholder="https://…" aria-label="Source address {{ $i + 1 }}">
                            @error("sources.$i.url") <p class="err">{{ $message }}</p> @enderror
                        </div>
                        <button type="button" wire:click="removeSource({{ $i }})" class="btn btn-danger btn-sm self-start" aria-label="Remove source {{ $i + 1 }}"><x-admin.icon name="trash" class="size-4" /></button>
                    </div>
                @endforeach
                <p class="hint">Linked at the bottom of the article. Cite what you checked.</p>
            </div></section>
        </div>

        {{-- Side column --}}
        <aside class="space-y-6">
            <section class="panel"><div class="panel-pad space-y-4" style="padding-top:1.7rem">
                <h2 class="panel-title">Publish</h2>

                <div>
                    <label class="lbl" for="status">Status</label>
                    <select id="status" wire:model="status" class="inp">
                        <option value="draft">Draft — hidden</option>
                        <option value="published">Published — visible when the time comes</option>
                    </select>
                </div>
                <div>
                    <label class="lbl" for="publishAt">Goes live</label>
                    <input id="publishAt" type="datetime-local" wire:model.live="publishAt" class="inp">
                    <p class="hint">Leave empty to go live as soon as it is published.</p>
                    @error('publishAt') <p class="err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="lbl" for="expiresAt">Times out</label>
                    <input id="expiresAt" type="datetime-local" wire:model.live="expiresAt" class="inp">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <button type="button" wire:click="expireIn(7)" class="btn btn-ghost btn-sm">+7 days</button>
                        <button type="button" wire:click="expireIn(30)" class="btn btn-ghost btn-sm">+30 days</button>
                        <button type="button" wire:click="expireIn(90)" class="btn btn-ghost btn-sm">+90 days</button>
                        <button type="button" wire:click="clearExpiry" class="btn btn-ghost btn-sm">Never</button>
                    </div>
                    <p class="hint">Times are in {{ config('app.timezone') }} (set APP_TIMEZONE in .env to change). After this moment the article disappears from the site on its own.</p>
                    @error('expiresAt') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-2 pt-1">
                    <button type="button" wire:click="save('published')" wire:loading.attr="disabled" class="btn btn-gold w-full">{{ $this->primaryLabel }}</button>
                    <button type="button" wire:click="save('draft')" wire:loading.attr="disabled" class="btn btn-ghost w-full">Save as draft</button>
                </div>
            </div></section>

            <section class="panel"><div class="panel-pad space-y-4" style="padding-top:1.7rem">
                <h2 class="panel-title">Details</h2>
                <div>
                    <label class="lbl" for="topic">Topic</label>
                    <select id="topic" wire:model.live="topic" class="inp">
                        <option value="">Choose…</option>
                        @foreach ($this->topics as $t)<option>{{ $t }}</option>@endforeach
                    </select>
                    @error('topic') <p class="err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="lbl" for="site">About which site <span class="normal-case tracking-normal opacity-70">(optional)</span></label>
                    <select id="site" wire:model="site" class="inp">
                        <option value="">None</option>
                        @foreach ($this->siteNames as $n)<option>{{ $n }}</option>@endforeach
                    </select>
                    @error('site') <p class="err">{{ $message }}</p> @enderror
                </div>
                <p class="hint">The newest article on each page is the cover story, set wide in two columns. The rest follow in a three-column row.</p>
                <div>
                    <label class="lbl" for="note">Private note</label>
                    <textarea id="note" rows="3" wire:model="note" class="inp" placeholder="Fact-check reminders. Never shown publicly."></textarea>
                    @error('note') <p class="err">{{ $message }}</p> @enderror
                </div>
            </div></section>

            <section class="panel"><div class="panel-pad" style="padding-top:1.7rem">
                <h2 class="panel-title mb-3">Preview</h2>
                <div class="paper p-4 shadow-xl" style="border-top: 5px solid #d4af37">
                    <p class="text-[.65rem] font-bold uppercase tracking-widest" x-text="$wire.topic || 'Topic'"></p>
                    <h3 class="mt-1 text-lg font-semibold leading-snug" x-text="$wire.title || 'Your headline'"></h3>
                    <div class="prose-art mt-3 text-[.82rem]" x-html="html || '<p style=&quot;opacity:.5&quot;>Your article appears here as you type.</p>'"></div>
                </div>
            </div></section>
        </aside>
    </form>
</div>
