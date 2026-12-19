@props([
    'history',
    'first',
    'second',
    'max' => null,
    'min' => 1,
])

<div
    x-data="{
        get history() {
            return {{ $history }};
        },

        get max() {
            return {{ $max ?? 'null' }} ?? Math.max(
                {{ $min }},
                ...this.history.map(item => item[@js($first)] ?? 0),
                ...this.history.map(item => item[@js($second)] ?? 0)
            );
        },

        points(key) {
            return this.history.map((item, i) => {
                const x = (60 - this.history.length + i) / 59 * 300;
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
        class="w-full h-24 border border-slate-300"
    >
        @for ($i = 1; $i < 4; $i++)
            <line
                x1="0" x2="300"
                y1="{{ $i * 25 }}"
                y2="{{ $i * 25 }}"
                stroke="#e2e8f0"
                stroke-width="0.5"
            />
        @endfor

        <polyline
            x-bind:points="points(@js($first))"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            vector-effect="non-scaling-stroke"
            class="text-blue-500"
        />

        <polyline
            x-bind:points="points(@js($second))"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            vector-effect="non-scaling-stroke"
            class="text-green-500"
        />
    </svg>
</div>
