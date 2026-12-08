@props(['index', 'menuItems', 'selected' => null, 'quantity' => 1])

@php
    $itemKey = "items.{$index}.menu_item_id";
    $qtyKey  = "items.{$index}.quantity";
@endphp

<div class="order-row" data-index="{{ $index }}">
    <div class="order-cell">
        <div class="select-wrap">
            <select name="items[{{ $index }}][menu_item_id]" aria-label="Menu item"
                    class="order-select {{ $errors->has($itemKey) ? 'invalid' : '' }}">
                <option value="">Select an item</option>
                @foreach ($menuItems as $menuItem)
                    <option value="{{ $menuItem->id }}" data-price="{{ $menuItem->price }}"
                            @selected((string) $selected === (string) $menuItem->id)>
                        {{ $menuItem->name }} (&#8369;{{ number_format((float) $menuItem->price, 2) }})
                    </option>
                @endforeach
            </select>
            <button type="button" class="remove-row" aria-label="Remove this item">&times;</button>
        </div>
        @error($itemKey) <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="order-cell">
        <span class="cell-label">Quantity:</span>
        <input type="number" name="items[{{ $index }}][quantity]" value="{{ $quantity }}"
               min="1" max="20" inputmode="numeric" aria-label="Quantity"
               class="qty-input {{ $errors->has($qtyKey) ? 'invalid' : '' }}">
        @error($qtyKey) <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="order-cell">
        <span class="cell-label">Price:</span>
        <span class="line-price">&#8369;0.00</span>
    </div>
</div>
