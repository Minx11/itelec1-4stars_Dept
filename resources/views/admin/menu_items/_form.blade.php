@if ($errors->any())
    <div>
        <p><strong>Please fix the following:</strong></p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $menuItem->name ?? '') }}">
    @error('name') <small>{{ $message }}</small> @enderror
</div>

<div>
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
        <option value="">Choose a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $menuItem->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <small>{{ $message }}</small> @enderror
</div>

<div>
    <label for="price">Price</label>
    <input type="text" id="price" name="price" value="{{ old('price', $menuItem->price ?? '') }}">
    @error('price') <small>{{ $message }}</small> @enderror
</div>

<div>
    <label>
        <input type="checkbox" name="is_available" value="1"
            {{ old('is_available', $menuItem->is_available ?? true) ? 'checked' : '' }}>
        Available
    </label>
</div>