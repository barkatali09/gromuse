<section class="gromuse-hero">
    <div class="hero-bg" style="background-image: url('{{ asset('assets/frontend/images/hero.png') }}');"></div>
    <div class="hero-overlay"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-6">

                <span class="hero-badge" data-aos="fade-right">
                    {{ $setting?->tagline }}
                </span>

                <h1 data-aos="fade-right" data-aos-delay="150">
                    {{ $setting?->hero_title }}
                    <span>{{ $setting?->hero_subtitle }}</span>
                </h1>

                <p data-aos="fade-right" data-aos-delay="300">
                    Get fresh vegetables, fruits and daily essentials
                    delivered from farm to your doorstep.
                </p>

                <div class="hero-buttons" data-aos="fade-up" data-aos-delay="450">
                    <a href="{{ route('shop') }}" class="btn btn-success btn-lg">
                        {{ $setting?->hero_button_text }}
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>

                     <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-lg">
                        {{ $setting?->hero_second_button_text }}
                       
                    </a>

                  
                </div>

                <div class="hero-features mt-5" data-aos="fade-up" data-aos-delay="600">
                    <div>
                        <i class="fa-solid fa-truck"></i>
                        <span>Fast Delivery</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-leaf"></i>
                        <span>Fresh Products</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-shield"></i>
                        <span>Quality</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>