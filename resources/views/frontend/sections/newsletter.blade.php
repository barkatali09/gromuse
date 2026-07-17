<section class="py-5" data-aos="fade-left">


    <div class="container">


        <div class="text-center">


            <h2>
                Subscribe Newsletter
            </h2>


            <p>
                Get latest offers and grocery deals.
            </p>



            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="row justify-content-center">

                @csrf


                <div class="col-md-5">

                    <input type="email" name="email" class="form-control" placeholder="Enter email" required>

                </div>


                <div class="col-md-2">

                    <button type="submit" class="btn btn-success w-100">

                        Subscribe

                    </button>

                </div>

            </form>


            @if(session('success'))

            <div class="alert alert-success mt-3">

                {{ session('success') }}

            </div>

            @endif



            @if(session('success'))

            <div class="alert alert-success mt-3">

                {{ session('success') }}

            </div>

            @endif



            @error('email')

            <div class="text-danger mt-2">

                {{ $message }}

            </div>

            @enderror



        </div>


    </div>


</section>