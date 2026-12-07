@props(['item'])

<article class="card">
    <div class="card-image">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
        @endif
    </div>
    <div class="card-body">
        <h3>{{ $item->name }}</h3>
        @if ($item->category)
            <p class="card-desc">{{ $item->category->name }}</p>
        @endif
        <p class="card-price">Price: &#8369;{{ number_format($item->price, 2) }}</p>
    </div>
</article>