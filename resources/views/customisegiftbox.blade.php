@extends('master')
@section('title', 'Customise Gift Boxes Gif')

@section('content')



<section class="category-section">
    <div class="container">
        <div class="category-section-heading mt-3 mb-3">
            <img src="{{ asset('userassets/images/design.png') }}" alt="">
        </div>
        <div class="container">
            <div class="text-center cat-heading">
                <h4>Gift Boxes</h4>
            </div>
        </div>

 
        
        <div class="product-section">
            <div class="row">


                @if(!empty($products))
                @foreach($products as $product)
                <div class="col-lg-2 col-md-4 col-sm-6 col-6">


                @php

                
                $productimage = $product->thumbnail;

                @endphp


                    <div class="sub-cat-product-img">
                        <i class="fa-regular fa-heart"></i>
                        
                        <!-- <span class="customise-btn">High Quality</span> -->
                        <!-- <img src="{{ asset('userassets/images/category/necklaceicon.png') }}" alt=""> -->
                        <a href="{{ route('giftdetail', ['slug' => $product->slug]) }}">
                            <img src="{{ asset('storage/app/public/uploads/giftbox/') }}/{{$productimage}}" class="img-fluid" >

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
                @endif
                
            </div>
        </div>


        <!-- <div class="product-section">
            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <i class="fa-regular fa-heart"></i>
                        <span class="customise-btn">Customisable</span>
                        <img src="{{ asset('userassets/images/product/beaded-braslet.png') }}" alt="">
                    </div>

                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>Charm Bracelet</h3>
                        <span>Regular Polish</span>
                        <p class="price">Rs.199 - Rs.499</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <i class="fa-solid fa-heart active"></i>
                        <img src="{{ asset('userassets/images/product/beaded-braslet.png') }}" alt="">
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>Charm Bracelet</h3>
                        <span>Regular Polish</span>
                        <p class="price">Rs.199 - Rs.499</p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                    <span class="customise-btn">Customisable</span>
                        <i class="fa-regular fa-heart"></i>
                        <img src="{{ asset('userassets/images/product/beaded-braslet.png') }}" alt="">
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>Charm Bracelet</h3>
                        <span>Regular Polish</span>
                        <p class="price">Rs.199 - Rs.499</p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <i class="fa-regular fa-heart"></i>
                        <img src="{{ asset('userassets/images/product/beaded-braslet.png') }}" alt="">
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>Charm Bracelet</h3>
                        <span>Regular Polish</span>
                        <p class="price">Rs.199 - Rs.499</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <i class="fa-regular fa-heart"></i>
                        <img src="{{ asset('userassets/images/product/beaded-braslet.png') }}" alt="">
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>Charm Bracelet</h3>
                        <span>Regular Polish</span>
                        <p class="price">Rs.199 - Rs.499</p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <i class="fa-regular fa-heart"></i>
                        <span class="customise-btn">Customisable</span>
                        <img src="{{ asset('userassets/images/product/beaded-braslet.png') }}" alt="">
                    </div>

                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>Charm Bracelet</h3>
                        <span>Regular Polish</span>
                        <p class="price">Rs.199 - Rs.499</p>
                    </div>
                </div>
            </div>
        </div> -->

    </div>
</section>


@endsection