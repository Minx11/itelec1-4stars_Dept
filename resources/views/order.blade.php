@extends('layouts.app')

@section('title', 'Place an Order | UCLM Canteen')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/order.css') }}">

    <section class="section order-section">
        <div class="container narrow">
            <h1 class="section-title center">Place an Order</h1>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    Please fix the highlighted fields and try again.
                </div>
            @endif

            <form id="order-form" method="POST" action="{{ route('orders.store') }}" novalidate>
                @csrf

                <div class="field-grid">
                    <div class="field">
                        <label for="customer_name">Customer Name:</label>
                        <input id="customer_name" type="text" name="customer_name" autocomplete="name"
                               value="{{ old('customer_name', session('customer_name')) }}"
                               class="{{ $errors->has('customer_name') ? 'invalid' : '' }}">
                        @error('customer_name') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number:</label>
                        <input id="phone" type="tel" name="phone" inputmode="tel" autocomplete="tel"
                               placeholder="09123456789" value="{{ old('phone') }}"
                               class="{{ $errors->has('phone') ? 'invalid' : '' }}">
                        @error('phone') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Column labels (the "Your orders:" label stays on mobile, the other two hide) --}}
                <div class="order-labels" aria-hidden="true">
                    <span>Your orders:</span>
                    <span>Quantity:</span>
                    <span>Price:</span>
                </div>

                @error('items') <p class="error">{{ $message }}</p> @enderror

                {{-- Order rows: one by default, another one only appears after "Place another order" --}}
                <div id="order-rows">
                    @php $rows = old('items', [['menu_item_id' => null, 'quantity' => 1]]); @endphp
                    @foreach ($rows as $i => $row)
                        <x-order-row :index="$i"
                                     :menu-items="$menuItems"
                                     :selected="data_get($row, 'menu_item_id')"
                                     :quantity="data_get($row, 'quantity', 1)" />
                    @endforeach
                </div>

                <div class="order-add">
                    <button type="button" id="add-row" class="add-row">
                        <span class="add-row-plus" aria-hidden="true">+</span>
                        <span>Place another order</span>
                    </button>
                </div>

                <div class="order-total">
                    <span>Your total is:</span>
                    <strong id="order-total" class="order-total-amount">&#8369;0.00</strong>
                </div>

                <div class="field field-time">
                    <label for="pickup_time">Pickup Time:</label>
                    <input id="pickup_time" type="time" name="pickup_time" value="{{ old('pickup_time') }}"
                           class="{{ $errors->has('pickup_time') ? 'invalid' : '' }}">
                    @error('pickup_time') <p class="error">{{ $message }}</p> @enderror
                </div>

                {{-- Sticks to the bottom of the screen until you reach the footer --}}
                <div class="order-bar">
                    <button type="submit" id="place-order" class="pill pill-gold-ring">Place order</button>
                </div>

                {{-- Blank row used by the "Place another order" button --}}
                <template id="order-row-template">
                    <x-order-row index="__INDEX__" :menu-items="$menuItems" />
                </template>
            </form>
        </div>
    </section>

    <script>
        (function () {
            var form = document.getElementById('order-form');
            if (!form) return;

            var rowsBox  = document.getElementById('order-rows');
            var template = document.getElementById('order-row-template');
            var addBtn   = document.getElementById('add-row');
            var totalEl  = document.getElementById('order-total');
            var placeBtn = document.getElementById('place-order');
            var MAX_QTY  = 20;

            function peso(n) {
                return '\u20B1' + n.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
            function rows() { return rowsBox.querySelectorAll('.order-row'); }
            function nextIndex() {
                var max = -1;
                rows().forEach(function (r) { max = Math.max(max, parseInt(r.dataset.index, 10) || 0); });
                return max + 1;
            }

            // Updates every row's price, the total, and which dropdown options are still free.
            function recalc() {
                var totalCents = 0;
                var chosen = [];

                rows().forEach(function (row) {
                    var sel   = row.querySelector('select');
                    var qtyEl = row.querySelector('input[type="number"]');
                    var opt   = sel.options[sel.selectedIndex];
                    var price = opt ? parseFloat(opt.dataset.price) || 0 : 0;
                    var qty   = parseInt(qtyEl.value, 10);
                    if (!(qty > 0)) qty = 0;

                    var cents = Math.round(price * 100) * qty;
                    row.querySelector('.line-price').textContent = peso(cents / 100);
                    totalCents += cents;
                    if (sel.value) chosen.push(sel.value);
                });

                totalEl.textContent = peso(totalCents / 100);

                // An item picked in one row can't be picked again in another row.
                rows().forEach(function (row) {
                    var sel = row.querySelector('select');
                    Array.prototype.forEach.call(sel.options, function (o) {
                        o.disabled = o.value !== '' && sel.value !== o.value && chosen.indexOf(o.value) !== -1;
                    });
                });

                var optionCount = rowsBox.querySelector('select').options.length - 1;
                addBtn.disabled = rows().length >= optionCount;
            }

            // Price and total update as soon as the item or quantity changes.
            rowsBox.addEventListener('input', recalc);
            rowsBox.addEventListener('change', function (e) {
                if (e.target.matches('input[type="number"]')) {
                    var v = parseInt(e.target.value, 10);
                    if (!(v >= 1)) v = 1;
                    if (v > MAX_QTY) v = MAX_QTY;
                    e.target.value = v;
                }
                recalc();
            });

            // The x button removes a row (the last remaining row is just cleared).
            rowsBox.addEventListener('click', function (e) {
                var btn = e.target.closest('.remove-row');
                if (!btn) return;
                var row = btn.closest('.order-row');

                if (rows().length > 1) {
                    row.remove();
                } else {
                    row.querySelector('select').value = '';
                    row.querySelector('input[type="number"]').value = 1;
                    row.querySelectorAll('.error').forEach(function (el) { el.remove(); });
                }
                recalc();
            });

            // "Place another order" adds one new dropdown + quantity row.
            addBtn.addEventListener('click', function () {
                var html = template.innerHTML.replace(/__INDEX__/g, String(nextIndex()));
                rowsBox.insertAdjacentHTML('beforeend', html);
                var all = rows();
                all[all.length - 1].querySelector('select').focus();
                recalc();
            });

            // Stop double clicks from sending the order twice.
            form.addEventListener('submit', function () {
                placeBtn.disabled = true;
                placeBtn.textContent = 'Placing order...';
            });
            window.addEventListener('pageshow', function () {
                placeBtn.disabled = false;
                placeBtn.textContent = 'Place order';
            });

            recalc();
        })();
    </script>
@endsection
