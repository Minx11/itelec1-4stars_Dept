@extends('layouts.app')

@section('title', 'Order Status | UCLM Canteen')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/order.css') }}">

    @php
        $total = $order->items->sum(fn ($line) => $line->quantity * $line->unit_price);
    @endphp

    <section class="section">
        <div class="container">
            <h1 class="section-title center">Order Status</h1>

            @if (session('success'))
                <div class="alert alert-success status-flash" role="status">{{ session('success') }}</div>
            @endif

            <div class="status-card">
                <dl class="status-list">
                    <dt>Status:</dt>
                    <dd><span class="status-badge status-{{ \Illuminate\Support\Str::slug($order->status) }}">{{ ucfirst($order->status) }}</span></dd>

                    <dt>Customer Name:</dt>
                    <dd>{{ $order->customer_name }}</dd>

                    <dt>Contact:</dt>
                    <dd>{{ $order->phone }}</dd>

                    <dt>Pick-up Time:</dt>
                    <dd>{{ \Carbon\Carbon::parse($order->pickup_time)->format('g:i a') }}</dd>

                    <dt>Order placed on:</dt>
                    <dd>{{ $order->created_at->format('n/j/Y g:i a') }}</dd>
                </dl>
            </div>

            <div class="table-wrap">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="num">Qty</th>
                            <th class="num">Unit Price</th>
                            <th class="num">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $line)
                            <tr>
                                <td>{{ $line->menuItem->name ?? 'Item no longer on the menu' }}</td>
                                <td class="num">{{ $line->quantity }}</td>
                                <td class="num">&#8369;{{ number_format($line->unit_price, 2) }}</td>
                                <td class="num">&#8369;{{ number_format($line->quantity * $line->unit_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Total</td>
                            <td class="num">&#8369;{{ number_format($total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="status-actions">
                <a href="{{ route('orders.create') }}" class="pill pill-gold-ring">Place another order</a>
                <a href="{{ route('home') }}" class="pill">Exit</a>
            </div>
        </div>
    </section>

    {{-- Success pop up: only shows right after an order was placed, and it is the first thing you see --}}
    @if (session('success'))
        <div id="success-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="success-title">
            <div class="modal">
                <h2 id="success-title">Your order was successful!</h2>
                <p>Have a nice day, {{ $order->customer_name }}!</p>
                <button type="button" id="success-ok" class="modal-ok">OK!</button>
            </div>
        </div>

        <script>
            (function () {
                var modal = document.getElementById('success-modal');
                var ok = document.getElementById('success-ok');
                if (!modal || !ok) return;

                function close() {
                    modal.hidden = true;
                    document.body.classList.remove('modal-open');
                }

                document.body.classList.add('modal-open');
                ok.focus();
                ok.addEventListener('click', close);
                modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
                document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
            })();
        </script>
    @endif
@endsection
