<section class="gromuse-categories py-5" id="categories">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-5">

            <div data-aos="fade-right">

                <span class="category-tag">
                    🥦 Fresh & Organic
                </span>

                <h2 class="mt-2">
                    Shop By Category
                </h2>

                <p class="mb-0">
                    Explore our fresh grocery collections
                </p>

            </div>
            
            <div data-aos="fade-left">

                <a href="{{ route('categories.index') }}" class="btn btn-success rounded-pill px-4">

                    View All

                    <i class="fa-solid fa-arrow-right ms-2"></i>

                </a>
            </div>

        </div>

        <div class="row g-4">

            @foreach($categories as $category)

            <div class="col-xl-3 col-lg-3 col-md-4 col-6">

                @include('frontend.components.category-card', [
                'category' => $category
                ])

            </div>

            @endforeach

        </div>

    </div>

</section>