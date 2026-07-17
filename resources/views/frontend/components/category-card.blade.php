<a href="{{ route('shop.category',$category->slug) }}" class="category-card">


    <div class="category-img">


        <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}">


    </div>




    <h5>

        {{ $category->name }}

    </h5>



    <span>

        Fresh Products

    </span>



</a>