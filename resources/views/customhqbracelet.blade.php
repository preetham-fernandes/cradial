@extends('master')
@section('title', 'High Quality Charm Bracelet')

@section('content')

<section class="category-section chrambracletsection">
    <div class="container">
        <div class="category-section-heading mt-3 mb-3">
            <img src="{{ asset('userassets/images/charmcrown.png') }}" alt="">
            <h2>High Quality Charm Bracelet</h2>
            <!-- <span>Regular Polish</span> -->
            <img src="{{ asset('userassets/images/charmfooter.png') }}" alt="">



            <span class="d-block d-sm-none scrolldown">Scroll down</span>
        </div>
        <div class="container">
            


            <div class="product_detail owl-carousel owl-theme">
                               


                                <div class="item">
                                    
                                    <img src="{{ asset('userassets/images/hqcharm/1-Image-Charm-Bracelet.jpg') }}" alt="">
                                </div>
                                <div class="item">
                                    
                                    <img src="{{ asset('userassets/images/hqcharm/2-Image-Charm-Bracelet.jpg') }}" alt="">
                                </div>
                                <div class="item">
                                    
                                    <img src="{{ asset('userassets/images/hqcharm/3-Image-Charm-Bracelet.jpg') }}" alt="">
                                </div>
                                <div class="item">
                                    
                                    <img src="{{ asset('userassets/images/hqcharm/4-Image-Charm-Bracelet.jpg') }}" alt="">
                                </div>
                                

                            

                </div>
        </div>

        <div class="category-section-heading picknoimg mt-3 mb-3">
        <img src="{{ asset('userassets/images/charmcrown.png') }}" alt="">
            <h2>Pick the number of charms</h2>
        </div>
     

        <div class="product-section">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <!-- <span class="customise-btn">Customisable</span> -->
                        <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>3]) }}">
                            <img src="{{ asset('userassets/images/hqcharm/3-Charm-Bracelets-hq.gif') }}" alt="">
                        </a>
                    </div>

                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>3 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.349  <span class="linethrough">Rs.449</span></p>
                    </div>
                </div>
                

                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                    <!-- <span class="customise-btn">Customisable</span> -->
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>4]) }}">
                        <img src="{{ asset('userassets/images/hqcharm/4-Charm-Bracelets-HQ.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>4 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.449  <span class="linethrough">Rs.549</span></p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>5]) }}">
                        <img src="{{ asset('userassets/images/hqcharm/5-Charm-Bracelets-HQ.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>6]) }}">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                            </a>
                        </div>
                        <h3>5 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.549  <span class="linethrough">Rs.649</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>6]) }}">
                        <img src="{{ asset('userassets/images/hqcharm/6-Charm-Bracelets-HQ.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>6 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.649  <span class="linethrough">Rs.749</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>7]) }}">
                        <img src="{{ asset('userassets/images/hqcharm/7-Charm-Bracelets-HQ.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                           
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                           
                        </div>
                        <h3>7 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.749  <span class="linethrough">Rs.849</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>8]) }}">
                        <img src="{{ asset('userassets/images/hqcharm/8-Charm-Bracelets-HQ.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                            
                        </div>
                        <h3>8 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.849  <span class="linethrough">Rs.949</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>9]) }}">
                            <img src="{{ asset('userassets/images/hqcharm/9-Charm-Bracelets-HQ.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <a href="{{ url('make-high-quality-bracelet', ['n_of_charms'=>9]) }}">
                                <img  class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                            </a>

                        </div>
                        <h3>9 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.949  <span class="linethrough">Rs.1049</span></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


@endsection


@section('customscript')

<script>

$(document).ready(function () {
       

                        // Reinitialize Owl Carousel after appending new content
                        $(".product_detail").owlCarousel({
                            dots: false,
                            nav: true,
                            loop: true,
                            autoplay: true,
                            autoplayTimeout: 3000,
                            autoplayHoverPause: true,
                            responsive: {
                                0: {
                                    items: 1,
                                    margin:40
                                },
                                400: {
                                    items: 1,
                                    margin:40
                                },
                                600: {
                                    items: 3,
                                    margin:40
                                },
                                1000: {
                                    items: 4,
                                    margin:40
                                    
                                }
                            }
                        });
    });


                    // }
                
    
</script>

@endsection