

@if($products->isNotEmpty())
    @foreach($products as $product)
    <div class="col-lg-2 col-md-4 col-sm-6 col-6">


    @php

        // $productimage = json_decode($product->thumbnail, true)[0] ?? '';
        $wishlistData = getwhishlistdata($product->id);
    @endphp


        <div class="sub-cat-product-img">
            @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $product->id && $wishlistData->wishtype==2)
                <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($product->id)->id,'type'=>2]) }}" class="btn-hearticon">
                    
                    <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                </a>
            @else
                <a href="{{ route('addwishlist', ['product_id'=>$product->id,'type'=>2]) }}" class="btn-hearticon">
                <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                </a>
            @endif
            <!-- <span class="customise-btn">High Quality</span> -->
            <!-- <img src="{{ asset('userassets/images/category/necklaceicon.png') }}" alt=""> -->
            <a href="{{ route('giftdetail', ['slug' => $product->slug]) }}">
                <img src="{{ asset('storage/app/public/uploads/giftbox/') }}/{{$product->thumbnail}}" class="img-fluid" >
            </a>
        </div>

        <div class="sub-cat-product-details">
            <div class="text-center">
                <img class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
            </div>
          
            <h3>{{$product->giftbox_title}}</h3>
            <span>{{$product->giftbox_subtitle}}</span>
            <p class="price">Rs.{{$product->final_price}} - <span class="linethrough">Rs.{{$product->mrp}}</span></p>
        </div>
    </div>
    @endforeach
    @else
        <p class="text-center">No products available.</p>
    @endif
    
