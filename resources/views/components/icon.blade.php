@props(['name'])
<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('plus')     <path d="M12 5v14M5 12h14"/> @break
        @case('edit')     <path d="M4 20h4l10.5-10.5a2.12 2.12 0 0 0-3-3L5 17v3z"/><path d="M13.5 6.5l3 3"/> @break
        @case('trash')    <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/> @break
        @case('search')   <circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/> @break
        @case('back')     <path d="M19 12H5M11 6l-6 6 6 6"/> @break
        @case('alert')    <path d="M12 3l10 18H2L12 3z"/><path d="M12 10v5M12 18h.01"/> @break
        @case('check')    <circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/> @break
        @case('menu')     <path d="M4 6h16M4 12h16M4 18h10"/> @break
        @case('receipt')  <path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/> @break
        @case('external') <path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/> @break
        @case('code')     <path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/> @break
        @case('bars')     <path d="M4 6h16M4 12h16M4 18h16"/> @break
    @endswitch
</svg>
