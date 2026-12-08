@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    @php
        $statuses = $statuses ?? ['pending', 'preparing', 'ready', 'completed', 'cancelled'];
        $counts = $orders->groupBy(fn ($order) => strtolower($order->status))->map->count();
    @endphp

    <x-admin-page-header title="Orders" subtitle="Move each order through its statuses as it gets prepared." />

    @if ($errors->has('status'))
        <div class="flash flash-error" role="alert">
            <x-icon name="alert" />
            <span>{{ $errors->first('status') }}</span>
        </div>
    @endif

    <div class="stats">
        @foreach ($statuses as $status)
            <div class="stat stat-{{ \Illuminate\Support\Str::slug($status) }}">
                <span class="stat-label">{{ ucfirst($status) }}</span>
                <strong>{{ $counts->get($status, 0) }}</strong>
            </div>
        @endforeach
    </div>

    <div class="card">
        @if ($orders->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><x-icon name="receipt" /></div>
                <h2>No orders yet</h2>
                <p>New orders from the website will show up here.</p>
                <a href="{{ route('orders.create') }}" class="btn btn-primary" target="_blank" rel="noopener">
                    <x-icon name="external" /> Place a test order
                </a>
            </div>
        @else
            <div class="toolbar">
                <label class="search-box">
                    <x-icon name="search" />
                    <input type="search" placeholder="Search name, phone or #" aria-label="Search orders" data-table-search>
                </label>

                <div class="chip-row" role="group" aria-label="Filter by status">
                    <button type="button" class="filter-chip active" aria-pressed="true" data-status-chip="all">
                        All <span>{{ $orders->count() }}</span>
                    </button>
                    @foreach ($statuses as $status)
                        <button type="button" class="filter-chip" aria-pressed="false" data-status-chip="{{ $status }}">
                            {{ ucfirst($status) }} <span>{{ $counts->get($status, 0) }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table orders-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Pickup</th>
                            <th>Items</th>
                            <th class="num">Total</th>
                            <th>Status</th>
                            <th>Update status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            @php
                                $status = strtolower($order->status);
                                $orderTotal = $order->items->sum(fn ($line) => $line->quantity * $line->unit_price);
                            @endphp
                            <tr data-filter-row
                                data-status="{{ $status }}"
                                data-search="{{ \Illuminate\Support\Str::lower('#' . $order->id . ' ' . $order->customer_name . ' ' . $order->phone) }}">
                                <td data-label="Order">
                                    <span class="cell-title">#{{ $order->id }}</span>
                                    <small class="cell-sub">{{ $order->created_at->format('M j, g:i a') }}</small>
                                </td>
                                <td data-label="Customer">
                                    <span class="cell-title">{{ $order->customer_name }}</span>
                                    <small class="cell-sub">{{ $order->phone }}</small>
                                </td>
                                <td data-label="Pickup">{{ \Carbon\Carbon::parse($order->pickup_time)->format('g:i a') }}</td>
                                <td data-label="Items">
                                    <ul class="item-list">
                                        @foreach ($order->items as $line)
                                            <li><span>{{ $line->quantity }}&times;</span> {{ $line->menuItem->name ?? 'Removed item' }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td data-label="Total" class="num">&#8369;{{ number_format($orderTotal, 2) }}</td>
                                <td data-label="Status">
                                    <span class="badge badge-{{ \Illuminate\Support\Str::slug($status) }}"><i class="dot"></i>{{ ucfirst($status) }}</span>
                                </td>
                                <td data-label="Update status" class="update-col">
                                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="status-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" aria-label="New status for order #{{ $order->id }}">
                                            @foreach ($statuses as $option)
                                                <option value="{{ $option }}" @selected($option === $status)>{{ ucfirst($option) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        <tr class="no-results" hidden>
                            <td colspan="7">No orders match your filters.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
