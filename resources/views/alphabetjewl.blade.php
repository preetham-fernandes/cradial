@extends('master')
@section('title', $product->title)



@section('customstyle')
    <style>
        /* .zoomContainer {
    z-index: 9999 !important;
} */



.zoom-img {
    cursor: zoom-in;
    z-index: 1;
    position: relative;
}

.medium-zoom-overlay,
.medium-zoom-image--opened {
    z-index: 9999 !important; /* make sure zoomed image is above everything */
}

.zoom-img {
    cursor: zoom-in;
    max-width: 100%;
    height: auto;
    display: block;
}

    </style>
@endsection

@section('content')

<form action="{{ route('addtocart') }}" method="POST">
    @csrf


@if($product_slug==1)

<div class="mobilenavview mobileproductview">
    <div class=" d-flex justify-content-between align-items-center mb-3">
        <div class="backbtn">
            <a href="{{ route('go.back') }}">
                <img src="{{ asset('userassets/images/back-button.png') }}" alt="">
            </a>
        </div>
        <div class="btncart">
            <a href="{{ route('cart') }}">
                <img src="{{ asset('userassets/images/shopping-bag.png') }}" alt="">
</a>
        </div>
    </div>
</div>


@endif

<section class="product-section">
    <!-- <div class="container mt-2 mb-3">
        <div class="row no-gutters">
            <div class="col-md-5 pr-2">
                <div class="card productimg">
                    <img src="{{ asset('userassets/images/Bracelet-18K-Yellow-Gold-Vermeil-00.jpg') }}"
                        alt="Handbag Necklace">
                </div>
            </div>
            <div class="col-md-7">
                <div class=" p-3">

                    <div class="product-about">
                        <div>
                            <h4 class="font-weight-bold">Black Handbag </h4>
                            <p>Regular Polish Necklace</p>
                            <h4 class="font-weight-bold">Rs.350 <span>Rs.800</span></h4>
                        </div>
                        <div class="wishlist">
                            <i class="fa-regular fa-heart"></i>
                        </div>
                    </div>

                    <div class="buttons"> 
                        <button class="btn btn-outline-warning btn-long cart">Add to Cart</button>
                        <button class="btn btn-warning btn-long buy">Buy it Now</button> 
                    </div>
                    <hr>
                    <div class="product-description">
                        
                    </div>
                </div>

            </div>
        </div>
    </div> -->

 
    <div class="container">
        <div class="product-about row">

            <div class="col-sm-12 col-lg-5 col-12 product-image">
            
                <div class="productdetail owl-carousel owl-theme">
                                @php

                                $productimage = json_decode($product->images, true) ?? '';

                                @endphp

                            
                                @foreach($productimage as $pro)
                                <div class="item">
                                    
                                    <img src="{{ asset('storage/app/public/uploads/products/'.$pro) }}" 
                                    class="zoom-img" data-zoom-image="{{ asset('storage/app/public/uploads/products/'.$pro) }}"
                                    alt="Necklace 1">
                            
                                </div>
                                @endforeach

                            

                </div>
            </div>

            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="product_type" value="1">
            <input type="hidden" name="price" value="{{ $product->price }}">
            
            
            
            <div  class="col-sm-12 col-lg-7 col-12 product-details">

            <div class="row">
                <div class="col-md-6 col-10">
                    <h1>{{ $product->title }}</h1>
                    <p class="subtitle">{{ $product->subtitle }}</p>

                    <div class="d-flex">
                    <p class="price">Rs. {{ $product->price }} <span class="original-price">Rs. {{ $product->mrp }}</span>
                
                


                </p>


                
                @if($product->qty == 0)
                <p class="availability">Out of Stock</p>
                @else
                <p class="availability">In Stock</p>
                
                @endif

                </div>
                    

                    
                </div>

                <div class="col-md-6 col-2 text-end">

                @php
                $wishlistData = getwhishlistdata($product->id);
                @endphp
                
                @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $product->id && $wishlistData->wishtype==1)
                    <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($product->id)->id,'type'=>1]) }}" class="btn-hearticon">
                        <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                    </a>
                @else
                    <a href="{{ route('addwishlist', ['product_id'=>$product->id,'type'=>1]) }}" class="btn-hearticon">
                        
                        <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                    </a>
                @endif
                </div>
            </div>


            @php 
            
           
        

            @endphp

            <hr>
          
                @if(!empty($color_variation))


                <div class="color-options">
                    <label>Colours</label>
                    <div class="colors">
                        @foreach($color_variation as $variation)

                          @if(!empty($variation->qty) && $variation->qty > 0)
                        <a href="{{ route('detail', ['slug' => $variation->slug]) }}">
                            <label for="color{{$loop->iteration}}" class="color1">
                                <span style="background: {{ $variation->color_code }};"></span>
                                <input type="hidden" name="varient_id" value="{{ $product->id }}" > 
                            </label>
                        </a>
                            @endif
                        
                        @endforeach
                    
                    </div>
                </div>

                <hr>
                @endif


                


                @if(isset($alphabet_variation) && count($alphabet_variation)>0)
               <div class="alphabet-options">
                    <h6>{{ $product->alpha_zo_main_title}}</h6>

                
                    <div class="letters">
                    
                        @foreach ($alphabet_variation as $alphbet)
                        
                        <div class="button">
                            
                            <input type="radio" id="letter{{ $alphbet->id }}" name="varient_id" value="{{ $alphbet->id }}" checked>
                            <label for="letter{{ $alphbet->id }}">
                                {{$alphbet->varient_title}}
                            </label>
                        </div>
                        @endforeach

                        
                    </div>
                </div> 
                @endif
               
                @if(isset($size_variation) && count($size_variation)>0)
               <div class="alphabet-options">
                    <h6>{{ $product->size_other_title}}</h6>

                
                    <div class="sizes">
                    
                        @foreach ($size_variation as $size)
                        
                        <div class="button">
                            <input type="radio" id="letter{{ $size->id }}" name="varient_id" value="{{ $size->id }}" checked>
                            <label for="letter{{ $size->id }}">
                                {{$size->varient_title}}
                            </label>
                        </div>
                        
                        @endforeach

                        
                    </div>
                </div> 
                <hr>
                @endif

                @if($product->is_custom_bracelet==1)
                <div class="alphabet-options">
                    <h6>Number Of Beads</h6>
                    <div class="number-beads">
                        
                            <div>
                            
                                <input type="radio" id="size19" class="bead_size" name="bead_size" value="19">
                                 <label for="size19">   19 </label>

                                <span>(7 to 14 years of age)</span>
                            </div>
                            <div>
                            
                                <input type="radio" id="size20" class="bead_size" name="bead_size" value="20">
                                 <label for="size20">   20 </label>
                                <span>(For small wrist)</span>
                            </div>
                            <div>
                                
                                <input type="radio" id="size21" class="bead_size" name="bead_size" value="21" checked>
                                 <label for="size21">   21 </label>
                                <span>(Most Preferred size)</span>
                            </div>
                            <div>
                                
                                <input type="radio" id="size22" class="bead_size" name="bead_size" value="22">
                                 <label for="size22">   22 </label>
                                <span>(One over regular)</span>
                            </div>
                            <div>
                                
                                <input type="radio" id="size23" class="bead_size" name="bead_size" value="23">
                                 <label for="size23">   23 </label>
                                <span>(Healthy Wrists)</span>
                            </div>
                            <div>
                                
                                <input type="radio" id="size24" class="bead_size" name="bead_size" value="24">
                                 <label for="size24">   24 </label>
                                <span>(Very healthy wrists)</span>
                            </div>
                        
                    </div>

                    @if($product->is_custom_bracelet==1)
                    <button type="button" onclick="custombeaded({{$product->id}})"  class="customisebutton" fdprocessedid="x2gc5h">Customise (Add A Charm To Your bracelet)</button>
                    @endif
                </div>
                @endif


                <div class="quantity-control mt-4 mb-4">
                    
                    <button type="button" class="plusminus" id="decrease">-</button>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" data-product-id="{{$product->id}}" readonly>
                    <button  type="button" class="plusminus" id="increase" >+</button>

                 @php
    $showModal = ($product->category_id == 1 && $product->is_anti_tarnish_chain == 1) ||
                 ($product->category_id == 2 && $product->is_anti_tarnish_hook == 1);
@endphp

<button class="cradial1buttonmain add-to-cart"
        type="{{ $showModal ? 'button' : 'submit' }}"
        @if($showModal)
            data-bs-toggle="modal"
            data-bs-target="#upgradeModal"
        @endif>
    Add to Cart
</button>

                 

                    
                </div>
                
                <!-- @if($product->is_custom_bracelet!=1) -->
                  <!-- @endif -->
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    @if(!empty($product->other_description))
                    <div class="accordion-item">
                        <h2 class="accordion-header productdetailsdropdown" id="product-detail">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#product-detailcollapseOne" aria-expanded="false" aria-controls="product-detailcollapseOne">
                            <span><img src="{{ asset('userassets/images/icon/productdetail.png') }}"></span>   
                                Product Details
                            </button>
                        </h2>
                        <div id="product-detailcollapseOne" class="accordion-collapse collapse"
                            aria-labelledby="product-detail" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body pdecs">
                            <p class="productdetsildescription">{{ $product->description }}</p>

                            @php    
                                $otherdescription = json_decode($product->other_description, true) ?? [];
                            @endphp

                            @if(isset($otherdescription['otherdesc_title']) && isset($otherdescription['otherdesc_description']))
                                @foreach($otherdescription['otherdesc_title'] as $index => $title)
                                    <p class="title">{{ $title }} : <span>{{ $otherdescription['otherdesc_description'][$index] ?? '' }} </span></p>
                                @endforeach
                            @endif


                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($product->is_how_to_wear) && $product->is_how_to_wear==1)
                    <div class="accordion-item">
                        <h2 class="accordion-header productdetailsdropdown" id="flush-headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#product-detailcollapseTwo" aria-expanded="false" aria-controls="product-detailcollapseTwo">
                            <span><img src="{{ asset('userassets/images/icon/customize.png') }}"></span> 
                                {{$product->how_to_wear_title}}
                            </button>
                        </h2>
                        <div id="product-detailcollapseTwo" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">

                            <img src="{{ asset('storage/app/public/uploads/products') }}/{{$product->how_to_wear}}" class="img-fluid" >
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="accordion-item">
                        <h2 class="accordion-header productdetailsdropdown" id="flush-headingthree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#product-detailcollapsethree" aria-expanded="false"
                                aria-controls="product-detailcollapsethree">
                                <span><img src="{{ asset('userassets/images/icon/delivery.png') }}"></span> 
                                Delivery Time
                            </button>
                        </h2>
                        <div id="product-detailcollapsethree" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingthree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <p>Delivered within 3 days to 7 days after placing your order.</p>
                            </div>
                        </div>
                    </div>

                </div>
               
            </div>
        </div>



    
@if($product->category_id==1 && $product->is_anti_tarnish_chain==1)

<div class="modal fade" id="upgradeModal" tabindex="-1" aria-labelledby="upgradeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <h6 class="fw-normal">The chain which comes with this pendant is 'Regular Polish'.</h6>
                    <p>For an extra <span class="highlight">Rs.60</span>, upgrade to a "High Quality" polish chain that lasts longer. </p>

                    <div class="row text-center align-items-center my-3">
                        <div class="col-4">
                            <img src="{{ asset('userassets/images/product/Regular-polish-chain.jpg') }}" class="img-fluid opacity-75" alt="Regular Chain">
                        </div>
                        <div class="col-4">
                            <span class="upgradetext">Upgrade</span>
                            <!--<span class="fw-semibold text-muted directionarrow">→</span>-->
                            <img src="{{ asset('userassets/images/product/Arrow-PNG_11zon.png') }}" class="img-fluid opacity-75" alt="High Quality Chain">
                            
                        </div>
                        <div class="col-4">
                            <img src="{{ asset('userassets/images/product/hq-polish-chain.jpg') }}" class="img-fluid opacity-75" alt="High Quality Chain">
                        </div>
                    </div>
                    

                    <button type="submit"  name="checkupgradechain" value="1" class="btn btn-chainupgrade w-50 my-2">Add To Cart</button>
                    <button type="submit"name="checkupgradechain" value="0" class="btn btn-chainnothanks w-50" data-bs-dismiss="modal">No Thanks</button>
                </div>
            </div>
        </div>
    </div>

    @endif



@if($product->category_id==2 && $product->is_anti_tarnish_hook==1)

<div class="modal fade" id="upgradeModal" tabindex="-1" aria-labelledby="upgradeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <h6 class="fw-normal">The hooks which comes with this pendant is 'Regular Polish'.</h6>
                    <p>For an extra <span class="highlight">Rs.60</span>, upgrade to a "High Quality" polish hooks that lasts longer. </p>

                    <div class="row text-center align-items-center my-3">
                        <div class="col-5">
                            <img src="{{ asset('userassets/images/product/Regular-Polish-Hooks_11zon (1).jpg') }}" class="img-fluid opacity-75" alt="Regular Chain">
                        </div>
                        <div class="col-2">
                            <span class="upgradetext">Upgrade</span>
                            <span class="fw-semibold text-muted directionarrow">→</span>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('userassets/images/product/High-Quality-Hooks_11zon (1).jpg') }}" class="img-fluid opacity-75" alt="High Quality Chain">
                        </div>
                    </div>
                    
                    <button type="submit"   name="checkupgradechain" value="1" class="btn btn-chainupgrade w-100 my-2">Add To Cart</button>
                    <button type="submit"  name="checkupgradechain" value="0" class="btn btn-chainnothanks w-100" data-bs-dismiss="modal">No Thanks</button>
                </div>
            </div>
        </div>
    </div>

    @endif




        <hr>

        <div class="additional-info">
            <h2>Bought Together</h2>
            <div class="container">
                <div class="related-product owl-carousel owl-theme">
                    @if(isset($related_products) && count($related_products)>0)
                    @foreach($related_products as $related)

                        @php

                                
                                $productimage = json_decode($related->thumbnail, true)[0] ?? '';

                                @endphp

                    <div class="item">
                        <div class="product-image">
                            <a href="{{ route('detail', ['slug' => $related->slug]) }}">
                            <img src="{{ asset('storage/app/public/uploads/products/'.$productimage) }}"
                                alt="Travel-Friendly Jewelry Box">
                            </a>
                        </div>
                        <div class="product-details">
                            <h1>{{$related->title}} </h1>
                            <span>{{ $related->subtitle}}</span>
                            <p class="price">Rs. {{$related->price}} <span class="original-price">Rs. {{ $related->mrp}}</span></p>
                        </div>
                    </div>
                    @endforeach
                    @endif
                
                </div>
            </div>
        </div>
    </div>
</section>

</form>


<div class="modal fade" id="stockModal" tabindex="-1" aria-labelledby="upgradeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          
            <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body text-center">
                        <h5>Hello!</h5>
                        <p class=""></p>
                    
                </div>
            </div>
        </div>
    </div>





@endsection



@section('customscript')
<script src="https://unpkg.com/medium-zoom@1.0.6/dist/medium-zoom.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/elevatezoom/3.0.8/jquery.elevatezoom.min.js"></script> -->

<script>
    $(document).ready(function () {

       


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $("input[name='color']").change(function () {
            var colorId = $(this).val(); // Get selected color ID

            $.ajax({
                url: "{{ route('getColorDetails') }}", // Laravel route
                type: "POST",
                data: { color_id: colorId },
                success: function (response) {

                    // console.log(response);
                    // if (response.success) {

                        // $(".selected-color").text("Selected Color: " + response.data.varient_color);
                        // $(".color-preview").css("background", response.data.varient_color);


                        $(".productdetail").html(
                            `<div class="item">
                                <img src="${response.color_variation.original_image}" alt="Product Image">
                            </div>`
                        );

                     

                        // Reinitialize Owl Carousel after appending new content
                        $(".productdetail").owlCarousel('destroy').owlCarousel({
                            dots: true,
                            nav: false,
                            loop: true,
                            autoplay: true,
                            autoplayTimeout: 3000,
                            autoplayHoverPause: true,
                            responsive: {
                                0: {
                                    items: 1,
                                    
                                },
                                400: {
                                    items: 1,
                                    
                                },
                                600: {
                                    items: 1,
                                
                                },
                                1000: {
                                    items: 1,
                                    
                                }
                            }
                        });


                    // }
                },
                error: function () {
                    alert("Error fetching color details.");
                }
            });
        });
    });
    document.addEventListener("DOMContentLoaded", function () {
    const decreaseBtn = document.getElementById("decrease");
    const increaseBtn = document.getElementById("increase");
    const quantityInput = document.getElementById("quantity");
   
    decreaseBtn.addEventListener("click", function () {
        let value = parseInt(quantityInput.value, 10);
        if (value > parseInt(quantityInput.min, 10)) {
            quantityInput.value = value - 1;
        }
    });

    increaseBtn.addEventListener("click", function () {
        let value = parseInt(quantityInput.value, 10);
 const varient_id = document.querySelector('input[name="varient_id"]:checked');
    const varient_id_value = varient_id ? varient_id.value : null;

        console.log(varient_id_value);


        // Send AJAX request to check available quantity
        fetch('{{ url("check-quantity") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
            },
            body: JSON.stringify({
                product_id: quantityInput.dataset.productId,
                varient_id:varient_id_value // Assuming you set data-product-id on input
            })
        })
        .then(response => response.json())
        .then(data => {
            if (value < data.available_qty) {
                quantityInput.value = value + 1;
            } else {

                // console.log(data.available_qty);

                // Update the modal text
                document.querySelector("#stockModal .modal-body p").innerHTML = 
                    `We have only <strong>${data.available_qty}</strong> of those <br> available right now`;

                // Show the modal using Bootstrap 5's modal method
                var myModal = new bootstrap.Modal(document.getElementById('stockModal'));
                myModal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
});


function custombeaded(id){

   var bead_size= $('input[type="radio"]:checked').val();
    window.location.href = "{{ url('make-beaded-bracelet') }}/" + id + "/" + bead_size;
}


$('input[name="varient_id"]').on('change', function () {
        var selectedVariantId = $(this).val();

        $("#quantity").val(1); // Reset quantity to 1 when variant changes

        $.ajax({
            url: "{{ route('getproductvarient') }}", // Replace with your actual route
            type: "POST",
            data: {
                varient_id: selectedVariantId,
                _token: "{{ csrf_token() }}" // Include CSRF token for security
            },
            success: function (response) {
              
               
                $(".productdetail").html(
                            `<div class="item">
                                <img src="${response.aplha_variation.original_image}" alt="Product Image">
                            </div>`
                        );


                        // Reinitialize Owl Carousel after appending new content
                        $(".productdetail").owlCarousel('destroy').owlCarousel({
                            dots: true,
                            nav: false,
                            loop: true,
                            autoplay: true,
                            autoplayTimeout: 3000,
                            autoplayHoverPause: true,
                            responsive: {
                                0: {
                                    items: 1,
                                    
                                },
                                400: {
                                    items: 1,
                                    
                                },
                                600: {
                                    items: 1,
                                
                                },
                                1000: {
                                    items: 1,
                                    
                                }
                            }
                        });

            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
                
            }
        });
    });

  



                        // Destroy existing zoom (if switching images)
        $('.productdetail').on('translated.owl.carousel', function() {
            $('.zoom-img').removeData('elevateZoom');
            $('.zoomContainer').remove();
            $('.zoom-img').elevateZoom({
                zoomType: "inner", // inner zoom on hover
                cursor: "crosshair"
            });
        });

        // Initial zoom setup
        // $('.zoom-img').elevateZoom({
        //     zoomType: "inner",
        //     cursor: "crosshair"
        // });


           // Medium Zoom init
           const zoom = mediumZoom('.zoom-img', {
            margin: 24,
            background: '#000',
            scrollOffset: 40
        });

        // Re-bind zoom on slide change
        $('.productdetail').on('translated.owl.carousel', function () {
            zoom.detach(); // remove old bindings
            zoom.attach('.zoom-img'); // re-attach to current image
        });
</script>
@endsection