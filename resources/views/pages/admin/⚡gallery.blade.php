<?php

use App\Models\ImageNote;
use App\Support\Gallery;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Gallery')] class extends Component {
    /** @var array<int, array{file: string, url: string, ai: bool, comment: string}> */
    public array $rows = [];

    public array $featured = [];

    public function mount(): void
    {
        $this->rows = Gallery::all()
            ->map(fn ($i) => ['file' => $i['file'], 'url' => $i['url'], 'ai' => $i['ai'], 'comment' => (string) $i['comment']])
            ->values()->all();

        $this->featured = Gallery::featuredFiles()->all();
    }

    public function save(int $i): void
    {
        abort_unless(isset($this->rows[$i]), 404);

        $row = $this->rows[$i];
        abort_unless(Gallery::files()->contains($row['file']), 404);

        $this->validate([
            "rows.$i.comment" => ['nullable', 'string', 'max:400'],
            "rows.$i.ai" => ['boolean'],
        ], [], ["rows.$i.comment" => 'comment']);

        ImageNote::updateOrCreate(
            ['file' => $row['file']],
            ['comment' => trim($row['comment']) ?: null, 'ai' => (bool) $row['ai']],
        );

        Flux::toast(variant: 'success', text: 'Saved.');
    }
}; ?>

<div class="space-y-6">
    <header>
        <p class="eyebrow">Pictures</p>
        <h1 class="serif mt-1 text-4xl font-bold text-white">Gallery</h1>
        <p class="mt-2 max-w-2xl text-sm text-[#a8b4d8]">
            Write a comment for any picture. It appears under the picture wherever it is shown on the home page.
            Untick <em>AI generated</em> for anything that is a real photograph, and the label disappears.
            Pictures marked <span class="font-semibold text-[#f5d76e]">On the home page today</span> are the ones featured in the magazine spreads right now; the selection changes daily.
        </p>
    </header>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($rows as $i => $row)
            <section class="panel" id="{{ $row['file'] }}" wire:key="img-{{ $row['file'] }}">
                <div class="relative aspect-[4/3] bg-[#050b24]">
                    <img src="{{ $row['url'] }}" alt="{{ $row['file'] }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover" style="object-position: center 30%">
                    @if (in_array($row['file'], $featured, true))
                        <span class="absolute left-2 top-4 rounded-full bg-gradient-to-r from-[#d4af37] to-[#fbe28a] px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#1a1405] shadow">On the home page today</span>
                    @endif
                </div>
                <div class="space-y-3 p-4">
                    <p class="font-mono text-xs text-[#7d8bb5]">{{ $row['file'] }}</p>

                    <div>
                        <label class="lbl" for="c-{{ $i }}">Comment</label>
                        <textarea id="c-{{ $i }}" rows="3" maxlength="400" wire:model="rows.{{ $i }}.comment" class="inp" placeholder="Say something about this picture…"></textarea>
                        @error("rows.$i.comment") <p class="err">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-200">
                            <input type="checkbox" wire:model="rows.{{ $i }}.ai" class="size-4 accent-[#d4af37]"> AI generated
                        </label>
                        <button type="button" wire:click="save({{ $i }})" wire:loading.attr="disabled" class="btn btn-gold btn-sm">Save</button>
                    </div>
                </div>
            </section>
        @endforeach
    </div>

    @if ($rows === [])
        <div class="panel"><div class="panel-pad text-center text-[#a8b4d8]">No pictures found in public/images/gallery.</div></div>
    @endif
</div>
