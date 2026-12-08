@extends('layouts.admin')

@section('title', 'Edit menu item')

@section('content')
    <x-admin-page-header title="Edit menu item" subtitle="Changes are visible on the menu as soon as you save.">
        <x-slot:actions>
            <a href="{{ route('admin.menu-items.index') }}" class="btn btn-outline">
                <x-icon name="back" /> Back to list
            </a>
        </x-slot:actions>
    </x-admin-page-header>

    @include('admin.menu_items._form', [
        'action'      => route('admin.menu-items.update', $menuItem),
        'method'      => 'PUT',
        'menuItem'    => $menuItem,
        'submitLabel' => 'Update menu item',
    ])
@endsection
