@extends('layouts.app')

@section('content')
<header class="mb-8">
    <h1 class="text-4xl font-bold">Modern Navbar & Sidebar Collection</h1>
    <p class="text-neutral-400 mt-2">Kumpulan navigasi web siap pakai.</p>

    <form method="GET" action="{{ route('catalog') }}" class="mt-6 flex flex-wrap gap-3">
        @if ($category)
            <input type="hidden" name="category" value="{{ $category }}">
        @endif
        <input type="text" name="q" value="{{ $search }}"
               placeholder="Cari navigasi..."
               class="flex-1 min-w-60 rounded-lg bg-neutral-900 border border-neutral-800 px-4 py-2">
        <button class="rounded-lg bg-white text-black px-4 py-2 font-medium">Cari</button>
    </form>

    <nav class="flex flex-wrap gap-2 mt-4">
        <a href="{{ route('catalog') }}"
           class="px-3 py-1 rounded-full text-sm {{ ! $category ? 'bg-white text-black' : 'bg-neutral-900' }}">ALL</a>
        @foreach ($categories as $cat)
            <a href="{{ route('catalog', ['category' => $cat->category]) }}"
               class="px-3 py-1 rounded-full text-sm {{ $category === $cat->category ? 'bg-white text-black' : 'bg-neutral-900' }}">
                {{ \Illuminate\Support\Str::before($cat->category_label ?? $cat->category, '—') }}
            </a>
        @endforeach
    </nav>
</header>

<section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($navbars as $navbar)
        @php
            $mobile = $navbar->preview_mode === 'mobile';
            $fw = $mobile ? 390 : $navbar->preview_width;
            $fh = $mobile ? 844 : $navbar->preview_height;
        @endphp
        <article class="rounded-xl border border-neutral-800 bg-neutral-900 overflow-hidden {{ $mobile ? '' : 'lg:col-span-full' }}">
            <div class="relative overflow-hidden bg-[#101417] bg-[linear-gradient(#ffffff10_1px,transparent_1px),linear-gradient(90deg,#ffffff10_1px,transparent_1px)] bg-[size:28px_28px]"
                 style="{{ $mobile ? 'height: 420px' : 'aspect-ratio: '.$fw.' / '.$fh }}"
                 data-frame-w="{{ $fw }}"
                 data-frame-h="{{ $fh }}">
                <iframe src="{{ $navbar->demo_url }}" loading="lazy" title="Preview {{ $navbar->title }}"
                        class="absolute top-0 left-0 origin-top-left border-0"></iframe>
            </div>
            <div class="p-4">
                <h2 class="font-semibold">{{ $navbar->title }}</h2>
                <p class="text-sm text-neutral-400 mt-1">{{ $navbar->description_short }}</p>
                <a href="{{ route('navbar.show', $navbar) }}" class="inline-block mt-3 text-sm underline">Lihat kode →</a>
            </div>
        </article>
    @empty
        <p class="col-span-full text-center text-neutral-500 py-16">Tidak ada hasil. Coba kata kunci lain.</p>
    @endforelse
</section>
@endsection