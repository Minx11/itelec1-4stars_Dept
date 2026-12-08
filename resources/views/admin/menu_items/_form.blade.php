@php
    $selectedCategory = old('category_id', $menuItem->category_id ?? null);
    $isAvailable = (int) old('is_available', $menuItem ? (int) $menuItem->is_available : 1);
    $priceValue = old('price', $menuItem ? number_format((float) $menuItem->price, 2, '.', '') : '');
@endphp

@if ($errors->any())
    <div class="flash flash-error" role="alert">
        <x-icon name="alert" />
        <span>Please fix the highlighted fields and try again.</span>
    </div>
@endif

<form class="card form-card" method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-grid">
        <div class="field field-wide">
            <label for="name">Item name</label>
            <input id="name" name="name" type="text" maxlength="100" placeholder="e.g. Chicken Adobo"
                   value="{{ old('name', $menuItem->name ?? '') }}"
                   class="{{ $errors->has('name') ? 'invalid' : '' }}">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="{{ $errors->has('category_id') ? 'invalid' : '' }}">
                <option value="">Choose a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label for="price">Price</label>
            <div class="input-prefix {{ $errors->has('price') ? 'invalid' : '' }}">
                <span>&#8369;</span>
                <input id="price" name="price" type="number" step="0.01" min="0" inputmode="decimal"
                       placeholder="0.00" value="{{ $priceValue }}">
            </div>
            @error('price') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="field field-wide">
            <span class="field-label">Availability</span>
            <label class="switch">
                <input type="hidden" name="is_available" value="0">
                <input type="checkbox" name="is_available" value="1" @checked($isAvailable === 1)>
                <span class="switch-track"></span>
                <span class="switch-text">
                    <strong>Available on the menu</strong>
                    <small>Turn this off to hide the item from customers, for example when it’s sold out.</small>
                </span>
            </label>
            @error('is_available') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('admin.menu-items.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
</form>
