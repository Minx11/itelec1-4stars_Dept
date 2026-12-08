@extends('layouts.app')

@section('title', 'Edit Menu Item')

@section('content')
    <h2>Edit Menu Item</h2>

    <form method="POST" action="{{ route('admin.menu-items.update', $menuItem) }}" novalidate>
        @csrf
        @method('PUT')
        @include('admin.menu_items._form')
        <button type="submit">Update</button>
        <a href="{{ route('admin.menu-items.index') }}">Cancel</a>
    </form>
@endsection