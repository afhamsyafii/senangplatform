<svg class="ecosystem" viewBox="0 0 640 420" aria-hidden="true" fill="none">
    <defs>
        <radialGradient id="halo"><stop stop-color="#08cfff" stop-opacity=".72"/><stop offset="1" stop-color="#154de8" stop-opacity="0"/></radialGradient>
        <linearGradient id="plate" x2=".8" y2="1"><stop stop-color="#5efcff"/><stop offset=".35" stop-color="#1375fb"/><stop offset=".7" stop-color="#183de6"/><stop offset="1" stop-color="#02ebff"/></linearGradient>
        <linearGradient id="edge"><stop stop-color="#1467ee"/><stop offset=".44" stop-color="#2eeefe"/><stop offset=".5" stop-color="#cfffff"/><stop offset=".7" stop-color="#2777ff"/><stop offset="1" stop-color="#0036d4"/></linearGradient>
        <linearGradient id="tile" x2=".8" y2="1"><stop stop-color="#25467c"/><stop offset=".6" stop-color="#091e49"/><stop offset="1" stop-color="#091638"/></linearGradient>
        <filter id="blur" x="-50%" y="-60%" width="200%" height="220%"><feGaussianBlur stdDeviation="8"/></filter>
        <g id="layer">
            <path d="M-120 0V13 Q-120 21 -108 28 L-15 82 Q0 91 15 82 L108 28 Q120 21 120 13V0" fill="url(#edge)" stroke="#8aeaff"/>
            <path d="M-110 -13L-15 -68Q0 -77 15 -68L110 -13Q130 0 110 13L15 68Q0 77 -15 68L-110 13Q-130 0 -110 -13Z" fill="url(#plate)" stroke="#bdfaff" stroke-width="2"/>
        </g>
    </defs>
    <ellipse cx="320" cy="220" rx="312" ry="199" fill="url(#halo)" opacity=".56"/>
    <ellipse cx="320" cy="340" rx="147" ry="33" fill="url(#halo)"/>
    @foreach([270,208] as $radius)
        <ellipse cx="320" cy="210" rx="{{ $radius }}" ry="{{ $radius * .55 }}" stroke="#42d9ff" stroke-dasharray="4 5" opacity=".72"/>
    @endforeach
    @foreach([[93,130],[370,64],[510,316],[214,307],[183,338],[527,202],[112,210],[392,353]] as [$x,$y])
        <circle cx="{{ $x }}" cy="{{ $y }}" r="10" fill="cyan" filter="url(#blur)"/>
        <circle cx="{{ $x }}" cy="{{ $y }}" r="4" fill="#50ffff"/>
    @endforeach
    @foreach([247,200,153] as $y)
        <use href="#layer" x="320" y="{{ $y }}" filter="url(#blur)"/>
        <use href="#layer" x="320" y="{{ $y }}"/>
    @endforeach
    <path stroke="white" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" d="M320 120l39 21-39 21-39-21zM281 155l39 21 39-21M281 169l39 21 39-21"/>
    @foreach([
        [155,88,'Finance','M-12 9V0h4v9zm10 0V-7h4V9zm10 0V-14h4V9z'],
        [475,88,'Community','M-5 -6a5 5 0 1 0 10 0a5 5 0 1 0 -10 0M-9 10q0-16 18 0H-9M-11 -9q-8 4 0 7m22 -7q8 4 0 7M-16 8q0 -6 5 -6m22 0q5 0 5 6'],
        [55,210,'Commerce','M-16 -12h5l5 18h15l4 -13h-21M-5 11h1m10 0h1'],
        [585,210,'Learning','M-17 -5L0 -13 17 -5 0 3zM-10 0V7Q0 14 10 7V0M16 -5V6'],
        [155,332,'Care','M0 13L-13 0C-22 -11 -6 -18 0 -9C6 -18 22 -11 13 0ZM-13 0H-6L-3 -5 2 5 5 0H13'],
        [475,332,'Productivity','M-4 -12Q-4 -1 -15 0Q-4 1 -4 12Q-4 1 7 0Q-4 -1 -4 -12M10 -13V-5M6 -9H14M10 5V11M7 8H13']
    ] as [$x,$y,$name,$path])
        <g transform="translate({{ $x }} {{ $y }})">
            <rect x="-46" y="-40" width="92" height="80" rx="17" fill="url(#tile)" stroke="#548ee1"/>
            <path transform="translate(0 -10)" d="{{ $path }}" stroke="#85ebff" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round"/>
            <text y="24" fill="white" text-anchor="middle" font-size="13" font-weight="600">{{ __($name) }}</text>
        </g>
    @endforeach
</svg>
