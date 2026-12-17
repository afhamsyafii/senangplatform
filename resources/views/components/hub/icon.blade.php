@props(['name'])
@php
    $paths = [
        'hub.overview'=>'M3 10 12 3l9 7v10H15v-7H9v7H3Z',
        'hub.library'=>'M5 3h14v18l-7-4-7 4Z',
        'hub.favourites'=>'M12 2l3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1Z',
        'hub.recent'=>'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M12 6v6l4 3',
        'hub.apps'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'hub.recommendations'=>'M10 3l2.5 6.5L19 12l-6.5 2.5L10 21l-2.5-6.5L1 12l6.5-2.5ZM19 2v6m-3-3h6',
        'hub.discover'=>'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M16 8l-3 5-5 3 3-5Z',
        'profile.edit'=>'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21v-2q0-5 8-5t8 5v2',
        'hub.preferences'=>'M2 7h4m6 0h10M6 7a3 3 0 1 0 6 0 3 3 0 1 0-6 0M2 17h10m6 0h4M12 17a3 3 0 1 0 6 0 3 3 0 1 0-6 0',
        'security'=>'M5 10h14v11H5z M8 10V7a4 4 0 0 1 8 0v3',
        'hub.settings'=>'M10 2h4l.6 2.6 2.2 1.2 2.5-.8 2 3.5-2 2v3l2 2-2 3.5-2.5-.8-2.2 1.2L14 22h-4l-.6-2.6-2.2-1.2-2.5.8-2-3.5 2-2v-3l-2-2 2-3.5 2.5.8 2.2-1.2Z M16 12a4 4 0 1 1-8 0 4 4 0 1 1 8 0',
        'search'=>'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0M15 15l6 6',
        'exit'=>'M10 4H4v16h16v-6M12 12l9-9m-7 0h7v7',
        'down'=>'M6 9l6 6 6-6','menu'=>'M3 6h18M3 12h18M3 18h18',
        'info'=>'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M12 11v6m0-10v.5',
        'shield'=>'M12 2 3 6v5q0 7 9 11 9-4 9-11V6Z M8 12l3 3 5-6',
    ];
@endphp
<svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" stroke-width="1.8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $paths[$name] }}"/></svg>
