@extends('master')
@section('title', 'Bracelat Catagory')

@section('content')

<section class="category-section">
    <div class="container">
        <div class="category-section-heading mt-3 mb-3">
            <img src="{{ asset('userassets/images/design.png') }}" alt="">
            <h2>Charm Bracelet</h2>
        </div>
        <div class="container">
            <div class="sub-cat-product owl-carousel owl-theme">
                <div class="item">
                    <div class="subcat-image">
                        <img src="{{ asset('userassets/images/category/braceletsicon.png') }}" alt="">
                    </div>
                    <div class="text-center mt-3">
                        <p>Travel-Friendly </p>
                    </div>
                </div>
            </div>
        </div>


        <div class="product-section">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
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

                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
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

                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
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
            
            </div>
        </div>

    </div>
</section>


@endsection