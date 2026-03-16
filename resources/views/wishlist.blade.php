@extends('master')
@section('title', 'Wishlist')

@section('content')


<section class="checkout-section">
	<div class="container">
		<div class="order-summary">
			<div class="row">
			
				
				
					<div class="col-lg-12 col-sm-12 col-12">
    					<a href="{{ url('/go-back') }}" class="bacnkbtn">< back</a>
    					<div class="orderstatus-welcome-section">
    						<img src="{{ asset('userassets/images/icon/Wishlist-Icon.png') }}" alt="Order Status">
    						<h1>Wishlist</h1>
    					</div>
    				</div>
    				
    				
			</div>
			

            <div class="product-section">
                <div class="row">
                  
                  
                    
                    
                     @if(!empty($wishlistproduct))
                    
                    @foreach ($wishlistproduct as $product)
                    
                    
                    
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
                    
                    
                                    
                    
                    
                                        @endif
                                        
                
                
                </div>
            </div>



		</div>

	</div>
</section>





@endsection