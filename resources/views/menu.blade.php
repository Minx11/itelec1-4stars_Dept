@extends('layouts.app')

@section('title', 'Menu | UCLM Canteen')

@section('content')
    <section class="section">
        <div class="container">
            <h1 class="section-title center">Choose from our menu</h1>

            {{-- Search box: keeps the picked categories when searching --}}
            <form class="search" method="GET" action="{{ route('menu') }}" role="search">
                @foreach ($selected as $category)
                    <input type="hidden" name="categories[]" value="{{ $category }}">
                @endforeach
                <input type="search" name="q" value="{{ $search }}"
                       placeholder="Search for a dish or drink" aria-label="Search the menu">
            </form>

            {{-- Category chips: click to pick, click again (the x) to unpick. Multiple allowed. --}}
            <div class="pill-row" aria-label="Filter by category">
                @foreach ($chips as $chip)
                    <a href="{{ $chip['url'] }}"
                       class="pill {{ $chip['active'] ? 'pill-active' : '' }}"
                       aria-pressed="{{ $chip['active'] ? 'true' : 'false' }}">
                        {{ $chip['label'] }}
                        @if ($chip['active'])
                            <span class="pill-x" aria-label="remove filter">&times;</span>
                        @endif
                    </a>
                @endforeach
            </div>

            @if ($items->isEmpty())
                <p class="empty">
                    No items found. Try a different word or
                    <a class="text-link" href="{{ route('menu') }}">clear the filters</a>.
                </p>
            @else
                <div class="grid">
                    @foreach ($items as $item)
                        <x-menu-card :item="$item" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
