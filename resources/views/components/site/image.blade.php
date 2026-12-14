@props(['path' => null, 'sizes' => '100vw'])

@php
    $srcset = app(\App\Services\ResponsiveImages::class)->srcset($path);
@endphp

<img src="{{ $site->image($path) }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif {{ $attributes }}>
