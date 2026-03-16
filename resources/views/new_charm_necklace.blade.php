@extends('master')
@section('title', 'Charm Necklace')

@section('content')

<section class="category-section chrambracletsection">
    <div class="container">
        <div class="category-section-heading mt-3 mb-3">
       


            <img src="{{ asset('userassets/images/charmcrown.png') }}" alt="">
            <h2>Charm Necklace</h2>
            <span>Customised</span>
            <img src="{{ asset('userassets/images/charmfooter.png') }}" alt="">



            <span class="d-block d-sm-none scrolldown">Scroll down</span>
        </div>
        <div class="container">
            


            <div class="product_detail owl-carousel owl-theme">
               
                    <div class="item">
                        
                        <img src="{{ asset('userassets/images/charmneck/Charm-Necklace-1.jpg') }}" alt="">
                    </div>
                    <div class="item">
                        
                        <img src="{{ asset('userassets/images/charmneck/Charm-Necklace-2.jpg') }}" alt="">
                    </div>
                    <div class="item">
                        
                        <img src="{{ asset('userassets/images/charmneck/Charm-Necklace-3.jpg') }}" alt="">
                    </div>  
                    <div class="item">
                        
                        <img src="{{ asset('userassets/images/charmneck/Charm-Necklace-4.jpg') }}" alt="">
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
                         <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>1]) }}">
                            <img src="{{ asset('userassets/images/charmneck/1-Charm-Necklace-GIF.gif') }}" alt="">
                        </a>
                    </div>

                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>1 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.199 - <span class="linethrough">Rs.299</span></p>
                    </div>
                </div>


                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <!-- <span class="customise-btn">Customisable</span> -->
                         <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>2]) }}">
                            <img src="{{ asset('userassets/images/charmneck/2-Charm-Necklaces-GIF.gif') }}" alt="">
                        </a>
                    </div>

                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>2 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.299 - <span class="linethrough">Rs.399</span></p>
                    </div>
                </div>


                


                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <!-- <span class="customise-btn">Customisable</span> -->
                         <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>3]) }}">
                            <img src="{{ asset('userassets/images/charmneck/3-Charm-Necklace-GIF.gif') }}" alt="">
                        </a>
                    </div>

                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>3 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.399 - <span class="linethrough">Rs.499</span></p>
                    </div>
                </div>
                

                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                    <!-- <span class="customise-btn">Customisable</span> -->
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>4]) }}">
                        <img src="{{ asset('userassets/images/charmneck/4-Charm-Necklaces-GIF.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>4 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.499 - <span class="linethrough">Rs.599</span></p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>5]) }}">
                        <img src="{{ asset('userassets/images/charmneck/5-Charm-Necklace-GIF.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>5]) }}">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                            </a>
                        </div>
                        <h3>5 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.599 - <span class="linethrough">Rs.699</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>6]) }}">
                        <img src="{{ asset('userassets/images/charmneck/6-Charm-Necklace-GIF.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                        </div>
                        <h3>6 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.699 - <span class="linethrough">Rs.799</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>7]) }}">
                        <img src="{{ asset('userassets/images/charmneck/7-Charm-Necklace-GIF.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>7]) }}">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                            </a>
                        </div>
                        <h3>7 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.799 - <span class="linethrough">Rs.899</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>8]) }}">
                        <img src="{{ asset('userassets/images/charmneck/8-Charm-Necklace-GIF.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>8]) }}">
                            <img  class="w-100 mb-1"src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                            </a>
                        </div>
                        <h3>8 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.899 - <span class="linethrough">Rs.999</span></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                    <div class="sub-cat-product-img">
                        <!-- <i class="fa-regular fa-heart"></i> -->
                        <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>9]) }}">
                        <img src="{{ asset('userassets/images/charmneck/9-Charm-Necklace-GIF.gif') }}" alt="">
                        </a>
                    </div>
                    <div class="sub-cat-product-details">
                        <div class="text-center">
                            <a href="{{ url('make-new-charm-necklace', ['n_of_charms'=>9]) }}">
                                <img  class="w-100 mb-1" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                            </a>

                        </div>
                        <h3>9 Charms</h3>
                        <span>with chain</span>
                        <p class="price">Rs.999 - <span class="linethrough">Rs.1099</span></p>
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
                            dots: true,
                            nav: false,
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
                                    items: 2,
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