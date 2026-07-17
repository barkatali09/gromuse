<div class="product-card h-100">

    {{-- Image --}}
    <div class="product-image">

        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">

        {{-- Discount --}}
        @if($product->sale_price)

        @php
        $discount = round((($product->price - $product->sale_price) / $product->price) * 100);
        @endphp

        <span class="discount-badge">
            -{{ $discount }}%
        </span>

        @endif

        {{-- Wishlist --}}
        @auth
        <form action="{{ route('wishlist.store',$product) }}" method="POST" class="wishlist-form">
            @csrf

            <button class="wishlist-btn">

                <i class="fa-regular fa-heart"></i>

            </button>
        </form>
        @endauth

    </div>

    {{-- Body --}}
    <div class="product-body">

        @if($product->category)
        <span class="category-pill">

            {{ $product->category->name }}

        </span>
        @endif

        <h4 class="product-title">

            {{ $product->name }}

        </h4>
        <p style="color:red;">
            {{ $product->description }}
        </p>

        {{-- Rating --}}
        {{-- <div class="rating">

            <i class="fas fa-star"></i>

            <span>

                {{ number_format($product->reviews_avg_rating ?? 0, 1) }}

            </span>

            <small>

                $product->reviews_count

            </small>

        </div> --}}

        {{-- Price --}}
        <div class="price-area">

            @if($product->sale_price)

            <span class="sale-price">

                ${{ number_format($product->sale_price,2) }}

            </span>

            <span class="old-price">

                ${{ number_format($product->price,2) }}

            </span>

            @else

            <span class="sale-price">

                ${{ number_format($product->price,2) }}

            </span>

            @endif

        </div>

        {{-- Stock --}}
        <div class="stock">

            @if($product->stock > 0)

            <span class="stock-in">

                <i class="fa-solid fa-circle-check"></i>

                In Stock

            </span>

            @else

            <span class="stock-out">

                <i class="fa-solid fa-circle-xmark"></i>

                Out of Stock

            </span>

            @endif

        </div>

        {{-- Buttons --}}
        <div class="product-footer">

            <form action="{{ route('cart.add',$product) }}" method="POST">

                @csrf

                <button class="btn add-cart-btn w-100">

                    <i class="fa-solid fa-cart-shopping me-2"></i>

                    Add to Cart

                </button>

            </form>

            <a href="{{ route('product.details',$product->slug) }}" class="details-link">

                View Details

                <i class="fa-solid fa-arrow-right ms-1"></i>

            </a>

        </div>

    </div>

</div>