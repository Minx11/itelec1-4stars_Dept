@extends('layouts.app')

@section('title', 'Add Menu Item')

@section('content')
    <h2>Add Menu Item</h2>

    <form method="POST" action="{{ route('admin.menu-items.store') }}" novalidate>
        @csrf
        @include('admin.menu_items._form')
        <button type="submit">Save</button>
        <a href="{{ route('admin.menu-items.index') }}">Cancel</a>
    </form>
@endsection