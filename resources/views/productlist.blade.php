


@if($slug=="bracelet" && !request()->getQueryString())


<div class="col-lg-2 col-md-4 col-sm-6 col-6">



<div class="sub-cat-product-img">


    <a href="{{ route('customise-bracelet') }}">  
        <img src="{{ asset('userassets/images/product/charm-bracelet-gif.gif') }}" class="img-fluid" >
    </a>
</div>

<div class="sub-cat-product-details">
    <div class="text-center">
        <img class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
    </div>
  
    <h3>Charm Bracelet</h3>
    <span>Regular Polish</span>
    <p class="price">Rs.199 - Rs.499</p>
</div>
</div>

<div class="col-lg-2 col-md-4 col-sm-6 col-6">



<div class="sub-cat-product-img">


    <a href="{{ route('high-quality-bracelet') }}">  
        <img src="{{ asset('userassets/images/product/charm-bracelet-hq-gif.gif') }}" class="img-fluid" >
    </a>
</div>

<div class="sub-cat-product-details">
    <div class="text-center">
        <img class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
    </div>
  
    <h3>Charm Bracelet</h3>
    <span>High Quality</span>
    <p class="price">Rs.199 - Rs.499</p>
</div>
</div>





@endif
@if($slug=="necklace" && !request()->getQueryString())

<div class="col-lg-2 col-md-4 col-sm-6 col-6">



<div class="sub-cat-product-img">


    <a href="{{ route('new-charm-necklace') }}">  
        <img src="{{ asset('userassets/images/charmnecklace.gif') }}" class="img-fluid" >
    </a>
</div>

<div class="sub-cat-product-details">
    <div class="text-center">
        <img class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
    </div>
  
    <h3>Charm Necklace</h3>
    <span>High Quality</span>
    <p class="price">Rs.399 - Rs.999</p>
</div>
</div>

@endif

@if($slug=="accessories" && !request()->getQueryString())

<div class="col-lg-2 col-md-4 col-sm-6 col-6">



<div class="sub-cat-product-img">


    <a href="{{ route('phone-charms') }}">  
        <img src="{{ asset('userassets/images/product/phone-charm-gif.gif') }}" class="img-fluid" >
    </a>
</div>

<div class="sub-cat-product-details">
    <div class="text-center">
        <img class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
    </div>
  
    <h3>Custom Phone Charm</h3>
    <span>High Quality</span>
    <p class="price">Rs.99</p>
</div>
</div>


<div class="col-lg-2 col-md-4 col-sm-6 col-6">



<div class="sub-cat-product-img">


    <a href="{{ route('watch-charm') }}">  
        <img src="{{ asset('userassets/images/product/watch-charm-gif.gif') }}" class="img-fluid" >
    </a>
</div>

<div class="sub-cat-product-details">
    <div class="text-center">
        <img class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
    </div>
  
    <h3>Watch Charm</h3>
    <span>High Quality</span>
    <p class="price">Rs.99</p>
</div>
</div>

@endif


   @if($products->isNotEmpty())
    @foreach($products as $product)

    
    
    <div class="col-lg-2 col-md-4 col-sm-6 col-6">

        @php
            $productimage = json_decode($product->thumbnail, true)[0] ?? '';
            $wishlistData = getwhishlistdata($product->id);
        @endphp

        <div class="sub-cat-product-img">
            @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $product->id && $wishlistData->wishtype==1)
                <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($product->id)->id,'type'=>1]) }}" class="btn-hearticon">
                    <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                </a>
            @else
                <a href="{{ route('addwishlist', ['product_id'=>$product->id,'type'=>1]) }}" class="btn-hearticon">
                    
                    <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                </a>
            @endif
            <!-- <span class="customise-btn">High Quality</span> -->
            <!-- <img src="{{ asset('userassets/images/category/necklaceicon.png') }}" alt=""> -->
            <a href="{{ route('detail', ['slug' => $product->slug]) }}">
                <img src="{{ asset('storage/app/public/uploads/products/') }}/{{$productimage}}" class="img-fluid" >
            </a>
        </div>

        <div class="sub-cat-product-details">
            <div class="text-center">
                <img class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
            </div>
          
            <h3>{{$product->title}}</h3>
            <span>{{$product->subtitle}}</span>
            <p class="price">Rs.{{$product->price}} - <span class="linethrough">Rs.{{$product->mrp}}</span></p>
        </div>
    </div>
    @endforeach
    @else
        <p class="text-center">No products available.</p>
    @endif
    
