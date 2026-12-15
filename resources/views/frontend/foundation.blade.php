<x-foundation-layout :title="__('Application catalogue')">
    <x-empty-state :title="__('Application catalogue')">
        {{ __('There are no applications to explore yet. Published applications will appear here.') }}
        <x-slot:illustration>
            <svg viewBox="0 0 360 300" fill="none" aria-hidden="true">
                <defs>
                    <linearGradient id="tile" x2=".8" y2="1">
                        <stop stop-color="#5995ff"/><stop offset="1" stop-color="#173ecc"/>
                    </linearGradient>
                    <path id="layer" d="M162 14Q180 5 198 14L323 77Q341 86 323 95L198 158Q180 167 162 158L37 95Q19 86 37 77Z"/>
                </defs>
                <use href="#layer" y="122" fill="#dde8ff"/>
                <use href="#layer" y="95" fill="#b3ceff" stroke="#789ff8"/>
                <use href="#layer" y="85" fill="#f5f9ff" stroke="#789ff8"/>
                <use href="#layer" y="58" fill="#719dff"/>
                <use href="#layer" y="48" fill="#daeaff" stroke="#719dff"/>
                <use href="#layer" y="20" fill="#1639ad"/>
                <use href="#layer" y="10" fill="url(#tile)"/>
                <g transform="matrix(1 .5 -1 .5 180 47)" fill="white">
                    <rect width="44" height="44" rx="9"/><rect y="54" width="44" height="44" rx="9"/>
                    <rect x="54" y="54" width="44" height="44" rx="9"/>
                    <rect x="54" width="44" height="44" rx="9" fill="#8cf4ec"/>
                </g>
            </svg>
        </x-slot:illustration>
    </x-empty-state>
</x-foundation-layout>
