@php
    $projection = $getProjection();
    $referencePins = $getReferencePins();
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{
            x: $wire.$entangle(@js($getXStatePath())),
            y: $wire.$entangle(@js($getYStatePath())),
            projection: @js($projection),
            snapToDots: true,
            pasted: '',
            pasteError: '',
            get hasPin() {
                return Number.isFinite(parseFloat(this.x)) && Number.isFinite(parseFloat(this.y));
            },
            get pinX() { return parseFloat(this.x) || 0 },
            get pinY() { return parseFloat(this.y) || 0 },
            get latitude() {
                return (this.projection.originLatitude - (this.pinY - this.projection.originY) / this.projection.pxPerLatitude).toFixed(5);
            },
            get longitude() {
                return (this.projection.originLongitude + (this.pinX - this.projection.originX) / this.projection.pxPerLongitude).toFixed(5);
            },
            clamp(value, max) {
                return Math.min(Math.max(value, 0), max);
            },
            snap(value) {
                const { dotSpacing, dotOffset } = this.projection;

                return Math.round((value - dotOffset) / dotSpacing) * dotSpacing + dotOffset;
            },
            place(rawX, rawY) {
                let nextX = this.clamp(rawX, this.projection.width);
                let nextY = this.clamp(rawY, this.projection.height);

                if (this.snapToDots) {
                    nextX = this.snap(nextX);
                    nextY = this.snap(nextY);
                } else {
                    nextX = Math.round(nextX * 2) / 2;
                    nextY = Math.round(nextY * 2) / 2;
                }

                this.x = nextX;
                this.y = nextY;
            },
            placeFromClick(event) {
                const svg = this.$refs.canvas;
                const point = svg.createSVGPoint();
                point.x = event.clientX;
                point.y = event.clientY;
                const local = point.matrixTransform(svg.getScreenCTM().inverse());

                this.place(local.x, local.y);
            },
            nudge(deltaX, deltaY) {
                const step = this.snapToDots ? this.projection.dotSpacing : 1;

                this.place(this.pinX + deltaX * step, this.pinY + deltaY * step);
            },
            placeFromCoordinates() {
                const numbers = (this.pasted.match(/-?\d+(?:[.,]\d+)?/g) || []).map((value) => parseFloat(value.replace(',', '.')));

                if (numbers.length < 2) {
                    this.pasteError = 'Tempel dua angka: lintang, bujur (contoh: -7.4245, 109.2302).';

                    return;
                }

                let [latitude, longitude] = numbers;

                if (Math.abs(latitude) > 90 || (Math.abs(latitude) > 20 && Math.abs(longitude) <= 20)) {
                    [latitude, longitude] = [longitude, latitude];
                }

                if (latitude > 0) {
                    latitude = -latitude;
                }

                const rawX = this.projection.originX + (longitude - this.projection.originLongitude) * this.projection.pxPerLongitude;
                const rawY = this.projection.originY + (this.projection.originLatitude - latitude) * this.projection.pxPerLatitude;

                if (rawX < 0 || rawX > this.projection.width || rawY < 0 || rawY > this.projection.height) {
                    this.pasteError = 'Koordinat berada di luar peta Pulau Jawa.';

                    return;
                }

                this.pasteError = '';
                this.place(rawX, rawY);
            },
        }"
        class="coverage-map-picker grid gap-3"
        {{ $getExtraAttributeBag() }}
    >
        <div class="relative overflow-hidden rounded-xl border border-gray-200 bg-[#f6f3ec] dark:border-white/10 dark:bg-white/5">
            <svg
                x-ref="canvas"
                viewBox="0 0 {{ $projection['width'] }} {{ $projection['height'] }}"
                class="block h-auto w-full cursor-crosshair select-none focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500"
                role="application"
                tabindex="0"
                aria-label="Peta Pulau Jawa. Klik untuk menaruh pin, atau gunakan tombol panah untuk menggeser pin."
                x-on:click="placeFromClick($event)"
                x-on:keydown.arrow-left.prevent="nudge(-1, 0)"
                x-on:keydown.arrow-right.prevent="nudge(1, 0)"
                x-on:keydown.arrow-up.prevent="nudge(0, -1)"
                x-on:keydown.arrow-down.prevent="nudge(0, 1)"
            >
                <g stroke="currentColor" class="text-gray-300 dark:text-white/15" stroke-dasharray="4 6">
                    @foreach ([196, 428, 659, 890, 1122] as $gridX)
                        <path d="M{{ $gridX }} 20v480" />
                    @endforeach
                    @foreach ([178, 294, 410] as $gridY)
                        <path d="M0 {{ $gridY }}h1280" />
                    @endforeach
                </g>
                <g class="fill-gray-400 dark:fill-white/40" font-size="13">
                    @foreach ([196 => '106°BT', 428 => '108°BT', 659 => '110°BT', 890 => '112°BT', 1122 => '114°BT'] as $gridX => $gridLabel)
                        <text x="{{ $gridX - 20 }}" y="32">{{ $gridLabel }}</text>
                    @endforeach
                    @foreach ([178 => '6°LS', 294 => '7°LS', 410 => '8°LS'] as $gridY => $gridLabel)
                        <text x="1226" y="{{ $gridY - 6 }}">{{ $gridLabel }}</text>
                    @endforeach
                </g>

                @include('partials.java-map-dots')

                {{-- Other saved locations, for reference --}}
                <g class="pointer-events-none">
                    @foreach ($referencePins as $referencePin)
                        <circle cx="{{ $referencePin['x'] }}" cy="{{ $referencePin['y'] }}" r="{{ $referencePin['isHub'] ? 9 : 6 }}" fill="#ffffff" stroke="#111214" stroke-opacity="0.55" stroke-width="2.5" />
                        <text x="{{ $referencePin['x'] + 11 }}" y="{{ $referencePin['y'] - 9 }}" font-size="13" font-weight="600" class="fill-gray-600 dark:fill-gray-300" paint-order="stroke" stroke="#f6f3ec" stroke-width="3">{{ $referencePin['name'] }}</text>
                    @endforeach
                </g>

                {{-- The pin being placed --}}
                <g x-show="hasPin" x-bind:transform="`translate(${pinX} ${pinY})`" class="pointer-events-none" style="display: none">
                    <line x1="-30" y1="0" x2="30" y2="0" stroke="#111214" stroke-width="1.5" stroke-dasharray="3 4" />
                    <line x1="0" y1="-30" x2="0" y2="30" stroke="#111214" stroke-width="1.5" stroke-dasharray="3 4" />
                    <circle r="22" fill="#ff5a1f" fill-opacity="0.18" />
                    <circle r="11" fill="#ff5a1f" stroke="#ffffff" stroke-width="4" />
                </g>
            </svg>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 text-sm text-gray-600 dark:text-gray-400">
            <p x-show="hasPin">
                Pin: <span class="font-medium text-gray-950 dark:text-white" x-text="`X ${pinX} · Y ${pinY}`"></span>
                <span class="mx-1 text-gray-300 dark:text-white/20">|</span>
                ≈ <span class="font-medium text-gray-950 dark:text-white" x-text="`${latitude}, ${longitude}`"></span>
            </p>
            <p x-show="! hasPin">Klik di mana saja pada peta untuk menaruh pin.</p>

            <label class="inline-flex cursor-pointer items-center gap-2">
                <input type="checkbox" x-model="snapToDots" class="fi-checkbox-input">
                Tempelkan ke titik peta
            </label>
        </div>

        <div class="grid gap-1">
            <label class="text-sm font-medium text-gray-950 dark:text-white" for="{{ $getId() }}-coordinates">
                Atau tempel koordinat dari Google Maps
            </label>
            <div class="flex gap-2">
                <input
                    id="{{ $getId() }}-coordinates"
                    type="text"
                    inputmode="decimal"
                    x-model="pasted"
                    x-on:keydown.enter.prevent="placeFromCoordinates()"
                    placeholder="-7.4245, 109.2302"
                    class="block w-full rounded-lg border-none bg-white px-3 py-1.5 text-sm text-gray-950 shadow-sm ring-1 ring-gray-950/10 focus:ring-2 focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/20"
                >
                <x-filament::button type="button" color="gray" x-on:click="placeFromCoordinates()">
                    Pasang pin
                </x-filament::button>
            </div>
            <p x-show="pasteError" x-text="pasteError" class="text-sm text-danger-600 dark:text-danger-400" style="display: none"></p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Di Google Maps, klik kanan lokasi lalu klik angka koordinat untuk menyalinnya.</p>
        </div>
    </div>
</x-dynamic-component>
