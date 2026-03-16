@extends('master')
@section('title', 'Custom Giftbox')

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
    <div class="container">
        
        <div class="product-about row">
            <div class="col-sm-12 col-lg-5 col-12 product-image">
                <div class="gift-box owl-carousel owl-theme">


                    @php

                    $productimage = json_decode($product->giftbox_images, true) ?? '';

                    @endphp


                    @foreach ($productimage as $pro)
                    <div class="item">
                        
                            <img src="{{ asset('storage/app/public/uploads/giftbox/'.$pro) }}" alt="Necklace 1">


                    </div>
                    @endforeach
                    <!-- <div class="item">
                        <img src="{{ asset('userassets/images/banner/b-1.jpg') }}" alt="gift box">
                    </div> -->
                </div>
            </div>
            <input type="hidden" name="product_id" class="form-control mt-2" value="{{$product->id}}" placeholder="Enter custom text">
            <input type="hidden" name="product_type" class="form-control mt-2" value="5" >
            <input type="hidden" name="quantity" class="form-control mt-2" value="1" >
            <div class="col-sm-12 col-lg-7 col-12 giftbox-product-details">
            
            @if(!empty($gift_boxes))
            @foreach($gift_boxes as $boxes)

               
                @php
            $productimage = json_decode($boxes->products, true) ?? [];
            $validProduct = null;

            // Find the first product with qty > 0
            foreach ($productimage as $product1) {
                if (isset($product1['qty']) && $product1['qty'] > 0) {
                    $validProduct = $product1;
                    break;
                }
            }
        @endphp

        @if($validProduct)
            <div class="diffgiftbox">
                <div class="giftbox-img giftbox-imgs{{$boxes->id}}" >
                    <img src="{{ asset('storage/app/public/uploads/giftbox/'.$validProduct['product_image']) }}" alt="Giftbox Product">
                    <input type="hidden" name="giftboxid[]" class="form-control mt-2" value="{{$boxes->id}}">
                    <input type="hidden" name="giftboxproductid[]" class="form-control mt-2" value="{{ $validProduct['gid'] }}">
                </div>
                <div class="giftbox-details">
                    <h1>{{$boxes->title}}</h1>
                    <p class="giftsubtitle">{{$boxes->sub_title}}</p>
                    <button type="button" onclick="jewapply({{$boxes->id}},{{$validProduct['gid']}})" class="giftboxbtn">Pick Different Jewellery</button>
                </div>
            </div>
        @endif
                
            @endforeach
            @endif

                <!-- <div class="diffgiftbox">
                    <div class="giftbox-img">
                        <img src="{{ asset('userassets/images/banner/b-1.jpg') }}" alt="gift box">
                    </div>
                    <div class="giftbox-details">
                        <h1>3 Evil Eye Gold</h1>
                        <p>stainless Steel Bangle </p>
                        <button class="giftboxbtn">Pick Different Jewellery </button>
                    </div>
                </div> -->
                <!-- <hr> -->

                <p class="price">Rs. {{ $product->final_price }} <span class="original-price">Rs. {{ $product->mrp }}</span></p>

                @if(!empty($cartid))
                <input type="hidden" name="cart_id" value="{{$cartid}}">
                @endif

                
                @php

                // $productimage = json_decode($product->thumbnail, true)[0] ?? '';
                $wishlistData = getwhishlistdata($product->id);
            @endphp
                <div class=" mt-4 mb-4">
                
                    <button type="submit" class="cradial1buttonmain giftboxaddtocart">Add to
                        Cart</button>

                  
                </div>


                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header productdetailsdropdown" id="product-detail">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#product-detailcollapseOne" aria-expanded="false"
                                aria-controls="product-detailcollapseOne">
                                <span><img src="{{ asset('userassets/images/icon/productdetail.png') }}"></span>
                                Product Details
                            </button>
                        </h2>
                        <div id="product-detailcollapseOne" class="accordion-collapse collapse"
                            aria-labelledby="product-detail" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body pdecs">

                            <p class="productdetsildescription">{{ $product->short_description }}</p>

                            

                        
                                <!--<p class="title">COLOUR :<span>Blue</span></p>-->
                                <!--<p class="title">MATERIAL : <span>Glass Beads</span></p>-->
                                <!--<p class="title">CHAIN LENGTH :<span>21 cm</span></p>-->
                            
                        </div>
                        </div>
                    </div>
                    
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
                                Delivered within 3 days to 7 days after placing your order.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        
    </div>
</section>




<div class="modal fade" id="viewcart" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
	<span class="close-btn" id="closePopup">×</span>
      <div class="modal-body">
		
			<div id="viewdata"></div>

								
      	</div>
     
    </div>
  </div>
</div>

</form>


@endsection



@section('customscript')

<script>

    function selectthis(id,productid){

        // console.log(id);

        $('.giftbox-imgs'+productid).empty();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

        $.ajax({
            url: "{{ route('selectgiftboxdata') }}",
            type: 'POST',
            dataType:'JSON',
            data: {
                box_id: id,
                productid:productid
            },
            success: function(response) {  
                
                $('#viewcart').modal('hide');

                // console.log(response.product_image);
                
                $('.giftbox-imgs'+productid).append("<img src='{{ asset('storage/app/public/uploads/giftbox') }}/" + response.product_image + "' class='img-fluid'>");
                $('.giftbox-imgs'+productid).append('<input type="hidden" name="giftboxid[]" class="form-control mt-2" value="'+ response.giftboxid +'" placeholder="Enter custom text">');
                $('.giftbox-imgs'+productid).append('<input type="hidden" name="giftboxproductid[]" class="form-control mt-2" value="'+ response.gid +'" placeholder="Enter custom text">');


            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred while processing your request.');
            }
        });




    }

   function jewapply(box_id) {
        $('#viewdata').empty();
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

        $.ajax({
            url: "{{ route('viewgiftboxdata') }}",
            type: 'POST',
            data: {
                box_id: box_id,
            
            },
            success: function(response) {  
                $('#viewdata').append(response);

                // Reinitialize Owl Carousel
                $('.giftboxdetail').owlCarousel('destroy'); // Destroy if already initialized
                $('.giftboxdetail').owlCarousel({
                    loop: true,
                    margin: 10,
                    // nav: true,
                    // dots: true,
                    responsive: {
                        0: {
                            items: 1
                        },
                        600: {
                            items: 1
                        },
                        1000: {
                            items: 1
                        }
                    }
                });

                $('#viewcart').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred while processing your request.');
            }
        });
    }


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
        quantityInput.value = value + 1;
    });
});


</script>

@endsection