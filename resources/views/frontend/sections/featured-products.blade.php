<section class="featured-products-section py-5">

    <div class="container-fluid px-5">

        {{-- Section Header --}}
        <div class="section-header d-flex justify-content-between align-items-center flex-wrap mb-5">

            <div data-aos="fade-right">

                <span class="section-badge">
                    🌱 Fresh Picks
                </span>

                <h2 class="section-title mt-3">
                    Featured Products
                </h2>

                <p class="section-subtitle">
                    Hand-picked fresh groceries selected just for you.
                </p>

            </div>

            <div data-aos="fade-left">

                <a href="{{ route('shop') }}" class="view-all-btn">

                    View All

                    <i class="fa-solid fa-arrow-right ms-2"></i>

                </a>

            </div>

        </div>

        {{-- Products --}}
        <div class="row g-4">

            @foreach($products ?? [] as $product)

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}"
                data-aos-duration="700">

                @include('frontend.components.product-card',[
                'product'=>$product
                ])

            </div>

            @endforeach

        </div>

    </div>

</section>