@extends('layouts.app')

@section('title', 'Home | UCLM Canteen')

@section('content')
    <section class="hero">
        <img class="hero-art" src="{{ asset('images/hero-character.png') }}" alt="">
        <div class="hero-text">
            <h1>UCLM Campus Canteen</h1>
            <p>Online canteen ordering system for UCLM</p>
        </div>
    </section>

    <section class="section">
        <div class="container center">
            <h2 class="section-title">What are you craving today?</h2>
            <p class="lead">Pick a category and we will take you straight to the menu.</p>

            <div class="pill-row">
                @foreach ($categories as $category)
                    <a class="pill" href="{{ route('menu', ['categories' => [$category->id]]) }}">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="section section-tight">
            <div class="container">
                <h2 class="section-title center">Today's picks</h2>
                <div class="grid">
                    @foreach ($featured as $item)
                        <x-menu-card :item="$item" />
                    @endforeach
                </div>
                <p class="center"><a class="text-link" href="{{ route('menu') }}">See the full menu</a></p>
            </div>
        </section>
    @endif

    <section class="section section-alt">
        <div class="container info-grid">
            <div class="info">
                <h3>Open hours</h3>
                <p>Monday to Saturday<br>7:00 AM to 6:00 PM</p>
            </div>
            <div class="info">
                <h3>Where to find us</h3>
                <p>Ground floor, UCLM campus<br>beside the main quadrangle</p>
            </div>
            <div class="info">
                <h3>Questions?</h3>
                <p>Send us a note on the <a class="text-link" href="{{ route('contact') }}">contact page</a>.</p>
            </div>
        </div>
    </section>
@endsection
