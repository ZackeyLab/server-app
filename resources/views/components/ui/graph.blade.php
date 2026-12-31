@props([
    'history',
    'first',
    'second',
    'max' => null,
    'min' => 1,
    'limit' => 60,
])

<div
    x-data="{
        get samples() {
            return {{ $history }};
        },

        get max() {
            return {{ $max ?? 'null' }} ?? Math.max(
                {{ $min }},
                ...this.samples.map(item => item[@js($first)] ?? 0),
                ...this.samples.map(item => item[@js($second)] ?? 0)
            );
        },

        points(key) {
            return this.samples.map((item, i) => {
                const x = ({{ $limit }} - this.samples.length + i)
                    / Math.max(1, {{ $limit }} - 1) * 300;

                const y = 100 - (item[key] ?? 0) / this.max * 100;

                return `${x},${y}`;
            }).join(' ');
        }
    }"
    {{ $attributes }}
>
    <svg
        viewBox="0 0 300 100"
        preserveAspectRatio="none"
        class="w-full h-20 border-y border-border "
    >
        @for ($i = 1; $i < 4; $i++)
            <line
                x1="0"
                x2="300"
                y1="{{ $i * 25 }}"
                y2="{{ $i * 25 }}"
                stroke="currentColor"
                stroke-width="0.5"
                class="text-border"
            />
        @endfor

        <polyline
            x-bind:points="points(@js($first))"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            vector-effect="non-scaling-stroke"
            class="text-safe"
        />

        <polyline
            x-bind:points="points(@js($second))"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            vector-effect="non-scaling-stroke"
            class="text-caution"
        />
    </svg>
</div>
