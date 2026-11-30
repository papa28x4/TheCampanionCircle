@props(['route', 'href'])

@php($active = request()->routeIs($route))

<li>
    <a href="{{ $href }}"
        @class(['nav-link', 'is-active' => $active])
        @if($active) aria-current="page" @endif
        {{ $attributes }}>
        {{ $slot }}
    </a>
</li>