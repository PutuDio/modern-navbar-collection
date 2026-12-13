@extends('layouts.app')

@section('title', $navbar->title)

@section('content')
<a href="{{ route('catalog') }}" class="text-sm text-neutral-400">← Kembali</a>

<h1 class="text-3xl font-bold mt-4">{{ $navbar->title }}</h1>
<p class="text-neutral-400 mt-2">{{ $navbar->description_long }}</p>

<div class="mt-6 rounded-xl overflow-hidden border border-neutral-800 aspect-video"
     style="background-color:#101417; background-image:linear-gradient(#ffffff10 1px, transparent 1px), linear-gradient(90deg, #ffffff10 1px, transparent 1px); background-size:28px 28px;">
    <iframe src="{{ $navbar->demo_url }}" class="w-full h-full border-0" title="Demo {{ $navbar->title }}"></iframe>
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