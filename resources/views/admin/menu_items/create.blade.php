@extends('layouts.admin')

@section('title', 'Add menu item')

@section('content')
    <x-admin-page-header title="Add menu item" subtitle="Fill in the details below. It shows up on the menu right after saving.">
        <x-slot:actions>
            <a href="{{ route('admin.menu-items.index') }}" class="btn btn-outline">
                <x-icon name="back" /> Back to list
            </a>
        </x-slot:actions>
    </x-admin-page-header>

    @include('admin.menu_items._form', [
        'action'      => route('admin.menu-items.store'),
        'method'      => 'POST',
        'menuItem'    => null,
        'submitLabel' => 'Save menu item',
    ])
@endsection
