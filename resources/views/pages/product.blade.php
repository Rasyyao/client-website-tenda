@php
    $detail = $site->page('service-detail');
    $estimator = $detail['estimator'] ?? [];
    $pricelist = $detail['pricelist'] ?? [];
    $addonsCopy = $detail['addons'] ?? [];

    $contactPriceLabel = $pricelist['contact_price_label'] ?? 'Hubungi kami';
    $rupiah = fn (?int $amount): string => $amount === null ? $contactPriceLabel : 'Rp '.number_format($amount, 0, ',', '.');

    $gallery = collect($service->gallery ?? [])->filter()->values();
    if ($gallery->isEmpty() && filled($service->image)) {
        $gallery = collect([$service->image]);
    }
    $extraPhotos = max(0, $gallery->count() - 4);

    $priceItems = $service->priceItems;
    $pricedRows = $priceItems->filter(fn (\App\Models\PriceItem $row): bool => $row->price !== null)->values();
    $defaultRow = $pricedRows->firstWhere('is_popular', true) ?? $pricedRows->first();

    $priceColumns = is_array($service->price_columns) && count($service->price_columns) === 3
        ? $service->price_columns
        : ['Tipe & Ukuran', 'Luas', 'Kapasitas & Kegunaan'];
    $priceFilters = is_array($service->price_filters) ? $service->price_filters : [];
    $specs = is_array($service->specifications) ? $service->specifications : [];
    $addons = is_array($service->addons) ? $service->addons : [];

    $brandName = (string) $site->setting('site.name', 'Pratama Jaya');
    $whatsappBase = $site->whatsappUrl().'?text=';
    $orderMessage = fn (string $size): string => $site->whatsappUrl("Halo {$brandName}, saya ingin pesan {$service->name} ukuran {$size}.");

    $shareImage = $service->image ?: $gallery->first();
    $seoBreadcrumbs = [
        $site->content('global', 'nav.services_label', 'Layanan & Harga') => route('services'),
        $service->name => route('services.show', $service->slug),
    ];
    $serviceSchema = [app(\App\Services\StructuredData::class)->service($service, $shareImage ? url($site->image($shareImage)) : null)];
@endphp

<x-layout :title="$service->meta_title ?: 'Sewa '.$service->name" :description="$service->meta_description ?: $service->description" page-slug="service-detail" :image="$shareImage" :image-alt="$service->image_alt ?: $service->name" :breadcrumbs="$seoBreadcrumbs" :schema="$serviceSchema">
    <x-site.nav :dark="false" />

    <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-10">
        <nav class="mt-10 flex flex-wrap items-center gap-2 text-[15px] text-muted" aria-label="Breadcrumb">
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 hover:text-ink"><x-icon name="arrow-left" class="size-3.5" />{{ $detail['breadcrumb_root'] ?? 'Layanan & Harga' }}</a>
            <span class="text-line">/</span>
            <a href="{{ route('services') }}#katalog" class="hover:text-ink">{{ $service->category?->name ?? '' }}</a>
            <span class="text-line">/</span>
            <span class="font-bold text-ink" aria-current="page">{{ $service->name }}</span>
        </nav>
    </div>

    {{-- ============================== PRODUCT HERO ============================== --}}
    <section class="mx-auto mt-6 grid max-w-[1600px] gap-10 px-4 pb-24 sm:px-6 lg:grid-cols-[1.1fr_1fr] lg:gap-12 lg:px-10" data-gallery>
        <div data-reveal="hero">
            <div class="relative aspect-[700/540] overflow-hidden rounded-[28px] bg-ink">
                @foreach ($gallery as $index => $photo)
                    <x-site.image :path="$photo" alt="{{ $service->image_alt ?: $service->name }} — {{ $detail['gallery_photo_suffix'] ?? 'foto' }} {{ $index + 1 }}" width="1400" height="1080" data-gallery-image
                        :class="\Illuminate\Support\Arr::toCssClasses(['absolute inset-0 size-full object-cover transition-opacity duration-500', 'opacity-0' => $index !== 0])"
                        :loading="$index > 0 ? 'lazy' : null" :fetchpriority="$index === 0 ? 'high' : null" sizes="(min-width: 1024px) 55vw, 100vw" />
                @endforeach
                <span class="absolute top-5 left-5 rounded-full bg-white px-3 py-1.5 text-[13px] font-bold"><span data-gallery-current>1</span> / {{ $gallery->count() }} {{ $detail['gallery_photo_suffix'] ?? 'foto' }}</span>
                <button type="button" class="group absolute bottom-5 left-5 inline-flex items-center gap-3 rounded-full border border-white/25 bg-white/15 py-2 pr-5 pl-2 text-[15px] font-medium text-white backdrop-blur-md transition-colors hover:bg-white/25">
                    <span class="grid size-8 place-items-center rounded-full bg-brand transition-transform group-hover:scale-110"><x-icon name="play" class="size-3.5" /></span>
                    {{ $detail['gallery_video_label'] ?? 'Video proses pasang · 00:48' }}
                </button>
            </div>
            <div class="mt-4 grid grid-cols-4 gap-3 sm:gap-4">
                @foreach ($gallery->take(4) as $index => $photo)
                    <button type="button" data-gallery-thumb="{{ $index }}" aria-label="Lihat foto {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                        class="relative aspect-[163/112] overflow-hidden rounded-2xl ring-brand ring-offset-2 transition aria-current:ring-[3px] sm:rounded-[18px]">
                        <x-site.image :path="$photo" alt="{{ $service->image_alt ?: $service->name }} — {{ $detail['gallery_photo_suffix'] ?? 'foto' }} {{ $index + 1 }}" width="326" height="224" class="size-full object-cover transition-transform duration-500 hover:scale-110" loading="lazy" sizes="(min-width: 640px) 170px, 25vw" />
                        @if ($index === 3 && $extraPhotos > 0)
                            <span class="absolute inset-0 grid place-items-center bg-black/45 text-lg font-medium text-white" data-gallery-more>+{{ $extraPhotos }} {{ $detail['gallery_photo_suffix'] ?? 'foto' }}</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div data-reveal="hero" style="--reveal-delay:120ms">
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <x-site.eyebrow>{{ $service->kicker }}</x-site.eyebrow>
                @if (filled($service->badge))
                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2.5 py-1 text-[13px] font-bold text-brand"><x-icon name="star" class="size-3" />{{ $service->badge }}</span>
                @endif
            </div>
            <h1 class="mt-5 text-[52px] leading-none font-medium tracking-[-0.04em] sm:text-[72px]">{{ $service->name }}</h1>
            <p class="mt-6 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[15px] text-ink/75">
                @foreach (($service->stats ?? []) as $stat)
                    @if (! $loop->first)<span aria-hidden="true">·</span>@endif
                    <span>{{ $stat }}</span>
                @endforeach
            </p>
            <p class="mt-6 text-[17px] leading-relaxed text-muted">{{ $service->description }}</p>

            <dl class="mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                @foreach ($specs as $spec)
                    <div class="rounded-2xl bg-sand px-4 py-3.5">
                        <dt class="text-[13px] text-muted">{{ $spec['label'] ?? '' }}</dt>
                        <dd class="mt-1 text-[18px] font-medium">{{ $spec['value'] ?? '' }}</dd>
                    </div>
                @endforeach
            </dl>

            @if ($defaultRow)
                <div class="mt-6 rounded-[24px] border border-line p-6" data-estimator
                    data-rows='@json($pricedRows->map(fn (\App\Models\PriceItem $row): array => ['label' => $row->label, 'daily' => $row->price, 'package' => $row->package_price]))'
                    data-whatsapp="{{ $whatsappBase }}" data-product="{{ $service->name }}">
                    <div class="flex items-baseline justify-between gap-4">
                        <h2 class="text-lg font-bold">{{ $estimator['title'] ?? 'Estimasi cepat' }}</h2>
                        <p class="text-[13px] text-muted">{{ $estimator['area_note'] ?? '' }}</p>
                    </div>
                    <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
                        <label class="relative block rounded-2xl bg-sand px-4 pt-2.5 pb-2">
                            <span class="block text-[13px] text-muted">{{ $priceColumns[0] }}</span>
                            <select data-estimator-size class="w-full cursor-pointer appearance-none bg-transparent pr-6 text-lg font-medium focus:outline-none">
                                @foreach ($pricedRows as $row)
                                    <option value="{{ $loop->index }}" @selected($row->is($defaultRow))>{{ $row->label }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-4 bottom-4 size-2.5" viewBox="0 0 10 6" aria-hidden="true"><path d="M0 0h10L5 6z" fill="currentColor"/></svg>
                        </label>
                        <div class="rounded-2xl bg-sand px-4 pt-2.5 pb-2">
                            <span class="block text-[13px] text-muted" id="duration-label">{{ $estimator['duration_label'] ?? 'Durasi' }}</span>
                            <div class="flex items-center gap-4 text-lg font-medium" role="group" aria-labelledby="duration-label">
                                <button type="button" data-estimator-minus class="grid size-7 place-items-center rounded-full hover:bg-white" aria-label="Kurangi hari"><x-icon name="minus" /></button>
                                <output data-estimator-days aria-live="polite">1 hari</output>
                                <button type="button" data-estimator-plus class="grid size-7 place-items-center rounded-full hover:bg-white" aria-label="Tambah hari"><x-icon name="plus" /></button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex items-end justify-between gap-4 border-t border-line pt-6">
                        <div>
                            <p class="text-[15px] text-muted">{{ $estimator['total_label'] ?? 'Estimasi total' }}</p>
                            <p class="text-[13px] text-muted/80">{{ $estimator['total_note'] ?? '' }}</p>
                        </div>
                        <p class="text-[30px] font-medium tracking-tight tabular-nums sm:text-4xl" data-estimator-total aria-live="polite">{{ $rupiah($defaultRow->price) }}</p>
                    </div>
                    <div class="mt-4 flex gap-2.5">
                        <a href="{{ $orderMessage($defaultRow->label) }}" target="_blank" rel="noopener" data-estimator-order class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-brand px-6 py-3.5 text-[17px] font-bold text-white transition-colors hover:bg-brand-600">{{ $estimator['order_cta_label'] ?? 'Pesan via WhatsApp' }} <x-icon name="arrow-up-right" /></a>
                        <a href="{{ $estimator['pdf_cta_url'] ?? '#' }}" data-track="cta" class="inline-flex items-center gap-1.5 rounded-full border-[1.5px] border-ink px-5 py-3.5 text-[17px] font-bold transition-colors hover:bg-ink hover:text-white">{{ $estimator['pdf_cta_label'] ?? 'PDF' }} <x-icon name="arrow-down" /></a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ============================== PRICE LIST ============================== --}}
    <section class="bg-cream py-20 lg:py-28" aria-labelledby="pricelist-title">
        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-10">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                <div>
                    <x-site.eyebrow>{{ $pricelist['eyebrow'] ?? 'Price list' }}</x-site.eyebrow>
                    <h2 id="pricelist-title" class="mt-5 text-[40px] leading-[1.02] font-medium tracking-[-0.03em] sm:text-[64px]">{{ $pricelist['heading_prefix'] ?? 'Harga sewa' }} {{ $service->name }}.</h2>
                    <p class="mt-4 max-w-[700px] text-[17px] leading-relaxed text-muted">{{ $pricelist['description'] ?? '' }}</p>
                </div>
                @if (! empty($priceFilters))
                    <div class="no-scrollbar -mx-5 overflow-x-auto px-5">
                        <div class="flex w-max gap-1 rounded-full border border-line bg-white p-1.5 text-[15px]" role="group" aria-label="Filter harga" data-price-filters>
                            @foreach ($priceFilters as $filter)
                                <button type="button" data-price-filter="{{ $filter['key'] ?? 'all' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="rounded-full px-[18px] py-2.5 text-muted transition-colors hover:text-ink aria-pressed:bg-ink aria-pressed:font-bold aria-pressed:text-white">{{ $filter['label'] ?? '' }}</button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-12 overflow-hidden rounded-[24px] border border-line bg-white" data-reveal>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left">
                        <thead class="bg-ink text-white">
                            <tr class="text-[12px] tracking-[0.16em] uppercase">
                                @foreach ($priceColumns as $column)
                                    <th scope="col" class="px-7 py-4 font-bold">{{ $column }}</th>
                                @endforeach
                                <th scope="col" class="px-7 py-4 font-bold">{{ $pricelist['daily_column'] ?? 'Harga / hari' }}</th>
                                <th scope="col" class="px-7 py-4 font-bold">{{ $pricelist['package_column'] ?? 'Paket 3 hari' }}</th>
                                <th scope="col" class="px-7 py-4"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($priceItems as $row)
                                @php $isPopular = (bool) $row->is_popular; @endphp
                                <tr data-price-row data-group="{{ $row->group ?? '' }}" @class(['border-t border-line transition-colors first:border-t-0', 'bg-brand-50' => $isPopular, 'hover:bg-cream' => ! $isPopular])>
                                    <th scope="row" class="px-7 py-6 text-xl font-medium whitespace-nowrap">
                                        {{ $row->label }}
                                        @if ($isPopular)
                                            <span class="ml-2 rounded-full bg-brand px-2.5 py-1 align-middle text-[12px] font-bold text-white">{{ $pricelist['popular_badge'] ?? 'Paling dipilih' }}</span>
                                        @endif
                                    </th>
                                    <td class="px-7 py-6 text-[16px] text-muted">{{ $row->area }}</td>
                                    <td class="px-7 py-6 text-[16px] text-muted">{{ $row->capacity }}</td>
                                    <td @class(['px-7 py-6 text-xl font-bold whitespace-nowrap', 'text-brand' => $isPopular])>{{ $rupiah($row->price) }}</td>
                                    <td class="px-7 py-6 text-[16px] whitespace-nowrap text-muted">{{ $rupiah($row->package_price) }}</td>
                                    <td class="px-7 py-6 text-right">
                                        <a href="{{ $orderMessage($row->label) }}" target="_blank" rel="noopener" @class([
                                            'inline-flex items-center gap-1 rounded-full px-4 py-2.5 text-[14px] font-bold whitespace-nowrap transition-colors',
                                            'bg-brand text-white hover:bg-brand-600' => $isPopular,
                                            'border-[1.5px] border-ink hover:bg-ink hover:text-white' => ! $isPopular,
                                        ])>{{ $row->price === null ? ($pricelist['consult_label'] ?? 'Konsultasi') : ($pricelist['order_label'] ?? 'Pesan') }} <x-icon name="arrow-up-right" class="size-3.5" /></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-7 flex flex-col gap-4 text-[15px] sm:flex-row sm:items-center sm:justify-between">
                <ul class="flex flex-wrap gap-x-7 gap-y-2">
                    @foreach (($pricelist['notes'] ?? []) as $note)
                        <li class="flex items-center gap-2"><x-icon name="check" class="size-3.5" />{{ $note }}</li>
                    @endforeach
                </ul>
                <a href="{{ $pricelist['download_url'] ?? '#' }}" data-track="cta" class="inline-flex items-center gap-1.5 font-bold underline underline-offset-4 hover:text-brand">{{ $pricelist['download_label'] ?? '' }} <x-icon name="arrow-down" class="size-3.5" /></a>
            </div>

            @if (! empty($addons))
                <div class="mt-24 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <h2 class="text-[32px] font-medium tracking-tight">{{ $addonsCopy['heading'] ?? 'Tambahan opsional' }}</h2>
                    <p class="text-[15px] text-muted">{{ $addonsCopy['subtitle'] ?? '' }}</p>
                </div>
                <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($addons as $index => $addon)
                        <li class="flex items-center gap-4 rounded-[20px] border border-line bg-white px-6 py-5 transition-shadow hover:shadow-lg hover:shadow-black/5" data-reveal style="--reveal-delay: {{ ($index % 3) * 80 }}ms">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-lg font-medium">{{ $addon['name'] ?? '' }}</h3>
                                <p class="mt-0.5 truncate text-[14px] text-muted">{{ $addon['note'] ?? '' }}</p>
                            </div>
                            <p class="text-right">
                                <span class="block text-lg font-bold whitespace-nowrap">{{ $rupiah(isset($addon['price']) ? (int) $addon['price'] : null) }}</span>
                                <span class="block text-[12px] text-muted">/ {{ $addon['unit'] ?? '' }}</span>
                            </p>
                            <a href="{{ $site->whatsappUrl("Halo {$brandName}, saya ingin menambahkan ".($addon['name'] ?? '')." untuk sewa {$service->name}.") }}" target="_blank" rel="noopener" class="grid size-10 shrink-0 place-items-center rounded-full bg-sand text-brand transition-colors hover:bg-brand hover:text-white" aria-label="Tambah {{ $addon['name'] ?? '' }}">
                                <x-icon name="plus" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-layout>
