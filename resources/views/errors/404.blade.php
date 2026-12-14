@php
    $notFound = $site->content('global', 'not_found', []);
    $listedServices = \App\Models\Service::query()->active()->orderBy('sort_order')->get(['slug', 'name', 'short_name']);
@endphp

<x-layout :title="$notFound['title'] ?? 'Halaman tidak ditemukan'" :noindex="true">
    <x-site.nav :dark="false" />

    <section class="mx-auto max-w-[1600px] px-4 pt-20 pb-28 sm:px-6 lg:px-10 lg:pt-28">
        <x-site.eyebrow>404</x-site.eyebrow>
        <h1 class="mt-6 max-w-[900px] text-[44px] leading-[1] font-medium tracking-[-0.035em] sm:text-7xl">{{ $notFound['heading'] ?? 'Halaman ini tidak ditemukan.' }}</h1>
        <p class="mt-6 max-w-[560px] text-[17px] leading-relaxed text-muted">{{ $notFound['body'] ?? 'Alamatnya mungkin salah ketik atau halamannya sudah dipindah. Coba mulai dari daftar layanan kami di bawah.' }}</p>

        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-full bg-ink px-6 py-3.5 text-[15px] font-bold text-white transition-colors hover:bg-brand">{{ $site->content('global', 'nav.home_label', 'Beranda') }}</a>
            <a href="{{ route('services') }}" class="inline-flex items-center justify-center rounded-full border-[1.5px] border-ink px-6 py-3.5 text-[15px] font-bold transition-colors hover:bg-ink hover:text-white">{{ $site->content('global', 'nav.services_label', 'Layanan & Harga') }}</a>
        </div>

        @if ($listedServices->isNotEmpty())
            <ul class="mt-16 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($listedServices as $listedService)
                    <li>
                        <a href="{{ route('services.show', $listedService->slug) }}" class="group flex items-center justify-between gap-4 rounded-2xl border border-line px-5 py-4 font-bold transition-colors hover:border-ink">
                            {{ $listedService->name }}
                            <x-icon name="arrow-up-right" class="shrink-0 text-muted transition-colors group-hover:text-brand" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layout>
