@extends('layouts.app')

@section('title', 'Admin: Menu Items')

@section('content')
    <h2>Admin: Menu Items</h2>

    <p>
        <a href="{{ route('admin.menu-items.index') }}">Menu Items</a> |
        <a href="{{ route('admin.orders.index') }}">Orders</a>
    </p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <p><a href="{{ route('admin.menu-items.create') }}">+ Add new item</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>₱{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->is_available ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('admin.menu-items.edit', $item) }}">Edit</a>

                        <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}"
                              onsubmit="return confirm('Delete {{ addslashes($item->name) }}? This cannot be undone.');"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No items yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection