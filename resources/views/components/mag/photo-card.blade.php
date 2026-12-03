{{--
    Photo card template.
    Usage:  <x-mag.photo-card :image="$item" variant="wide|square|feature" />
    $item is the array from App\Support\Gallery::item(): file, url, ai, comment.
    The comment area is always reserved: visitors see the comment when there is one,
    and admins see an "Add a comment" slot that links to the Gallery page.
--}}
@props(['image', 'variant' => 'wide'])

@php
    $isAdmin = auth()->user()?->is_admin;
    $hasCaption = filled($image['comment']) || $isAdmin;
    $feature = $variant === 'feature';
    $ratio = match ($variant) {
        'square' => 'aspect-square',
        'feature' => 'aspect-[16/10] md:aspect-auto md:min-h-[22rem]',
        default => 'aspect-[16/10]',
    };
@endphp

<figure {{ $attributes->class(['paper-page flex overflow-hidden', $feature ? 'flex-col md:flex-row' : 'flex-col']) }}>
    <div class="relative overflow-hidden bg-[#0a1438] {{ $ratio }} {{ $feature && $hasCaption ? 'md:w-3/5' : '' }} {{ $feature && ! $hasCaption ? 'md:w-full' : '' }}">
        <img src="{{ $image['url'] }}" alt="{{ $image['ai'] ? 'AI generated artwork' : 'Photograph' }}" loading="lazy"
             class="absolute inset-0 h-full w-full object-cover" style="object-position: center 30%">
        @if ($image['ai'])
            <span class="pointer-events-none absolute bottom-2 left-2 rounded-full bg-black/70 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-300">AI Generated</span>
        @endif
    </div>

    @if ($hasCaption)
        <figcaption class="flex flex-1 flex-col justify-center {{ $variant === 'square' ? 'p-4' : 'p-5 sm:p-6' }}">
            @if ($image['comment'])
                <blockquote class="font-serif {{ $feature ? 'text-2xl leading-snug' : 'text-lg leading-snug' }} italic text-black">
                    <span class="mr-0.5 text-3xl font-bold leading-none text-[#b8901f]" aria-hidden="true">&ldquo;</span>{{ $image['comment'] }}
                </blockquote>
                <p class="mag-by mt-3">&mdash; Sels-Pitts</p>
            @else
                <a href="{{ route('admin.gallery') }}#{{ $image['file'] }}"
                   class="block rounded-md border-2 border-dashed border-[#d4af37] px-4 py-5 text-center text-sm font-semibold text-[#8a6a14] hover:bg-[#d4af37]/10">
                    Add your comment here<span class="mt-1 block text-xs font-normal text-black/60">Only you see this prompt</span>
                </a>
            @endif
        </figcaption>
    @endif
</figure>
