@props(['name'])
@php
$paths = [
 'search'=>'M17 17l5 5 M19 10.5a8.5 8.5 0 1 1-17 0 8.5 8.5 0 1 1 17 0',
 'saved'=>'M5 21V5q0-2 2-2h10q2 0 2 2v16l-7-5z',
 'theme'=>'M21 14A9 9 0 0 1 10 3a9 9 0 1 0 11 11Z',
 'user'=>'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21q0-7 8-7t8 7',
 'arrow'=>'M21 12H3m7-7-7 7 7 7',
 'menu'=>'M3 6h18M3 12h18M3 18h18',
];
@endphp
<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $paths[$name] }}"/></svg>
