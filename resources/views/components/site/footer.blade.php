@php
    $socialLinks = $site->setting('social.links', []);
    $whatsappNumber = (string) $site->setting('contact.whatsapp', '');
@endphp

<footer class="bg-ink text-white">
    <div class="mx-auto max-w-[1600px] px-4 pt-16 pb-10 sm:px-6 lg:px-10 lg:pt-[88px]">
        <div class="grid gap-12 lg:grid-cols-[1fr_auto]">
            <div class="max-w-[380px]">
                <x-site.logo dark />
                <p class="mt-6 text-[15px] leading-relaxed text-white/60">{{ $site->setting('site.tagline') }}</p>
                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($socialLinks as $social)
                        <a href="{{ $social['url'] ?? '#' }}" data-track="social" class="rounded-full border border-white/20 px-4 py-2 text-sm transition-colors hover:border-brand hover:bg-brand">{{ $social['label'] ?? '' }}</a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-10 sm:grid-cols-[180px_200px_auto] lg:gap-10">
                <div>
                    <h2 class="text-[13px] font-bold tracking-[0.18em] text-brand uppercase">{{ $site->content('global', 'footer.pages_heading', 'Halaman') }}</h2>
                    <ul class="mt-5 space-y-3 text-base">
                        <li><a href="{{ route('home') }}" class="hover:text-brand">{{ $site->content('global', 'nav.home_label', 'Beranda') }}</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-brand">{{ $site->content('global', 'nav.services_label', 'Layanan & Harga') }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-brand">{{ $site->content('global', 'nav.about_label', 'Tentang Kami') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="text-[13px] font-bold tracking-[0.18em] text-brand uppercase">{{ $site->content('global', 'footer.services_heading', 'Layanan') }}</h2>
                    <ul class="mt-5 space-y-3 text-base">
                        @foreach ($footerServices as $service)
                            <li><a href="{{ route('services.show', $service->slug) }}" data-track="service" class="hover:text-brand">{{ $service->short_name ?: $service->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <h2 class="text-[13px] font-bold tracking-[0.18em] text-brand uppercase">{{ $site->content('global', 'footer.contact_heading', 'Kontak') }}</h2>
                    <ul class="mt-5 space-y-3 text-base">
                        <li><a href="tel:+{{ $whatsappNumber }}" class="hover:text-brand">{{ $site->setting('contact.phone') }}</a></li>
                        <li><a href="mailto:{{ $site->setting('contact.email') }}" class="hover:text-brand">{{ $site->setting('contact.email') }}</a></li>
                        <li>{{ $site->setting('contact.address') }}</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-7 text-sm text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $site->setting('site.legal_name') }}. {{ $site->content('global', 'footer.copyright_suffix', 'Semua hak dilindungi.') }}</p>
            <a href="#main" class="inline-flex items-center gap-1 text-white/80 hover:text-brand">{{ $site->content('global', 'footer.back_to_top_label', 'Kembali ke atas') }} <x-icon name="arrow-up" class="size-3.5" /></a>
        </div>
    </div>
</footer>
