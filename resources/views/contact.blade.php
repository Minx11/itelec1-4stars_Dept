@extends('layouts.app')

@section('title', 'Contact Us | UCLM Canteen')

@section('content')
    <section class="section">
        <div class="container narrow">
            <h1 class="section-title center">Contact Us</h1>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    Please fix the highlighted fields and try again.
                </div>
            @endif

            <form class="contact-form" method="POST" action="{{ route('contact.store') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           class="{{ $errors->has('name') ? 'invalid' : '' }}">
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="{{ $errors->has('email') ? 'invalid' : '' }}">
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="subject">Subject</label>
                    <input id="subject" type="text" name="subject" value="{{ old('subject') }}"
                           class="{{ $errors->has('subject') ? 'invalid' : '' }}">
                    @error('subject') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="6"
                              class="{{ $errors->has('message') ? 'invalid' : '' }}">{{ old('message') }}</textarea>
                    @error('message') <p class="error">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="pill pill-button">Send message</button>
            </form>
        </div>
    </section>
@endsection
