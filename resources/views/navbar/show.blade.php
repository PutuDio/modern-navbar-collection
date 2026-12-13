@extends('layouts.app')

@section('title', $navbar->title)

@section('content')
<a href="{{ route('catalog') }}" class="text-sm text-neutral-400">← Kembali</a>

<h1 class="text-3xl font-bold mt-4">{{ $navbar->title }}</h1>
<p class="text-neutral-400 mt-2">{{ $navbar->description_long }}</p>

@php
    $mobile = $navbar->preview_mode === 'mobile';
    $fw = $mobile ? 390 : $navbar->preview_width;
    $fh = $mobile ? 844 : $navbar->preview_height;
@endphp
<div class="relative mt-6 overflow-hidden rounded-xl border border-neutral-800 bg-[#101417] bg-[linear-gradient(#ffffff10_1px,transparent_1px),linear-gradient(90deg,#ffffff10_1px,transparent_1px)] bg-size-[28px_28px]"
     style="{{ $mobile ? 'height: 760px' : 'aspect-ratio: '.$fw.' / '.$fh }}"
     data-frame-w="{{ $fw }}"
     data-frame-h="{{ $fh }}">
    <iframe src="{{ $navbar->demo_url }}" class="absolute top-0 left-0 origin-top-left border-0" title="Demo {{ $navbar->title }}"></iframe>
</div>

<div class="mt-10 space-y-6">
    @foreach (['HTML' => $navbar->code_html, 'CSS' => $navbar->code_css, 'JavaScript' => $navbar->code_js] as $label => $code)
        @if ($code)
            <div>
                <div class="flex justify-between items-center mb-2">
                    <h2 class="font-semibold">{{ $label }}</h2>
                    <button type="button" class="copy-btn text-sm underline">Salin</button>
                </div>
                <pre class="rounded-lg bg-neutral-900 p-4 overflow-x-auto text-sm"><code>{{ $code }}</code></pre>
            </div>
        @endif
    @endforeach
</div>
@endsection