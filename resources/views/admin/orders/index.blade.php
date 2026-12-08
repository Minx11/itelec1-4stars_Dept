@extends('layouts.app')

@section('title', 'Admin: Orders')

@section('content')
    <h2>Admin: Orders</h2>

    <p>
        <a href="{{ route('admin.menu-items.index') }}">Menu Items</a> |
        <a href="{{ route('admin.orders.index') }}">Orders</a>
    </p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Pickup</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Change status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->pickup_time }}</td>
                    <td>{{ $order->items->count() }}</td>
                    <td>₱{{ number_format($order->items->sum(fn ($i) => $i->quantity * $i->unit_price), 2) }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No orders yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection