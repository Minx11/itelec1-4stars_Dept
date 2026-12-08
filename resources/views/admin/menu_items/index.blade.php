@extends('layouts.admin')

@section('title', 'Menu items')

@section('content')
    @php
        $total = $items->count();
        $available = $items->where('is_available', true)->count();
        $soldOut = $total - $available;
    @endphp

    <x-admin-page-header title="Menu items" subtitle="Add, edit and remove what shows up on the canteen menu.">
        <x-slot:actions>
            <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">
                <x-icon name="plus" /> Add menu item
            </a>
        </x-slot:actions>
    </x-admin-page-header>

    <div class="stats">
        <div class="stat">
            <span class="stat-label">Total items</span>
            <strong>{{ $total }}</strong>
        </div>
        <div class="stat stat-ok">
            <span class="stat-label">Available</span>
            <strong>{{ $available }}</strong>
        </div>
        <div class="stat stat-off">
            <span class="stat-label">Sold out</span>
            <strong>{{ $soldOut }}</strong>
        </div>
    </div>

    <div class="card">
        @if ($items->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><x-icon name="menu" /></div>
                <h2>No menu items yet</h2>
                <p>Add your first dish or drink and it will show up on the public menu.</p>
                <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">
                    <x-icon name="plus" /> Add menu item
                </a>
            </div>
        @else
            <div class="toolbar">
                <label class="search-box">
                    <x-icon name="search" />
                    <input type="search" placeholder="Search by name or category" aria-label="Search menu items" data-table-search>
                </label>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th class="num">Price</th>
                            <th>Status</th>
                            <th class="actions-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr data-filter-row
                                data-search="{{ \Illuminate\Support\Str::lower($item->name . ' ' . ($item->category->name ?? '')) }}">
                                <td data-label="Item"><span class="cell-title">{{ $item->name }}</span></td>
                                <td data-label="Category"><span class="chip">{{ $item->category->name ?? 'Uncategorized' }}</span></td>
                                <td data-label="Price" class="num">&#8369;{{ number_format((float) $item->price, 2) }}</td>
                                <td data-label="Status">
                                    @if ($item->is_available)
                                        <span class="badge badge-ok"><i class="dot"></i>Available</span>
                                    @else
                                        <span class="badge badge-off"><i class="dot"></i>Sold out</span>
                                    @endif
                                </td>
                                <td data-label="Actions" class="actions-col">
                                    <div class="row-actions">
                                        <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-sm btn-outline">
                                            <x-icon name="edit" /> Edit
                                        </a>

                                        {{-- Delete is a real form (DELETE), with a confirmation pop up before it is sent --}}
                                        <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}"
                                              data-confirm
                                              data-confirm-title="Delete this item?"
                                              data-confirm-text="“{{ $item->name }}” will be removed from the menu. This can’t be undone."
                                              data-confirm-button="Delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger-outline">
                                                <x-icon name="trash" /> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        <tr class="no-results" hidden>
                            <td colspan="5">No items match your search.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
