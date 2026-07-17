@if($banner)

<section class="promo-banner py-5">

    <div class="container-fluid px-5">


        <div class="p-5 rounded bg-success text-white shadow">


            <h2 data-aos="fade-right">

                {{ $banner->title }}

            </h2>


            <p data-aos="fade-right" data-aos-delay="200">

                {{ $banner->description }}

            </p>


            @if($banner->discount)

            <span class="badge bg-light text-success fs-6 mb-3">

                {{ $banner->discount }} OFF

            </span>

            @endif



            <br>


            <a href="{{ $banner->button_url }}" class="btn btn-light" data-aos="zoom-in" data-aos-delay="400">

                {{ $banner->button_text }}

            </a>


        </div>


    </div>

</section>

@endif