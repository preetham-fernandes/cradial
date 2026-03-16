@extends('master')
@section('title', 'Checkout')

@section('content')




<section class="checkout-section">
	<div class="container">
		<div class="order-summary">
			<div class="row">
				<div class="col-lg-6 col-sm-12 col-12">
					<div class="checkout-address pt-4">
						@if(!empty($users->first_name))
						<h5>{{ $users->first_name.' '.$users->last_name }}</h5>
						@endif

						@if(!empty($users->address))
						{{-- <p>Regular Polish Necklace</p> --}}
						<p>{{ $users->address.' '.$users->pincode }}</p>
						@endif

						@if(!empty($users->mobile))
						<p>Phone Number: {{ $users->mobile }}</p>
						@endif

					</div>
				</div>
			</div>
			<hr>


			<h2>Order Summary</h2>
			<div class="product-list row">
			@php $shippingcharages = 0; $customcartprice=0; @endphp

				@if(!empty($cartdetail))
		@foreach($cartdetail as $cart)

		@php 

		$customcartprice += $cart->price;

		$card_and_box = DB::table('tbl_cart_detail')
                                            ->where('cart_id', $cart->id)
                                            ->get();
											
		@endphp


		@if($cart->product_type==1)

		@php
				$images="";
                $images=json_decode($cart->images, true);
                // $images=$images[0];
                if(!empty($images)){
                    
                    $images=$images[0];
                
                }else{
                    $images=$cart->images;
                }

				@endphp

					

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="product-card">
					<div class="row">
						<div class="col-lg-5 col-5">
							<div class="checkout-product-image">
								

									@if($cart->original_image)

								<img src="{{ asset('storage/app/public/uploads/products/' . $cart->original_image) }}" alt="Necklace 1">
							@else

								<img src="{{ asset('storage/app/public/uploads/products/' . $images) }}" alt="Necklace 1">

							@endif

							</div>
						</div>
						<div class="col-lg-7 col-7">
							<div class="product-details">
								<h2 class="product-title">{{$cart->title}}</h2>
								<p class="product-subtitle">{{$cart->subtitle}}</p>
								<div class="product-price">Rs. {{$cart->product_price}}</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		

		@endif


		@if($cart->product_type==2)

		<div class="col-lg-12 col-sm-12 col-12">
			<div class="product-card">
				<div class="row">
					<div class="col-lg-5 col-5">
						<div class="checkout-product-image">
							
							
							<img src="{{ asset('userassets/images/product/charm-bracelet-gif.gif')}}" alt="Necklace 1"><br>
							
						</div>
					</div>
					<div class="col-lg-7 col-7">
					    <div class="product-details">
							<h2 class="product-title">Custom Charm Bracelet</h2>
							
							<div class="product-price">Rs. {{$cart->price}}</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		@endif
		
		@if($cart->product_type==3)

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="product-card">

					<div class="row">
					<div class="col-lg-5 col-5">

					<div class="checkout-product-image">
						

					<img src="{{ asset('userassets/images/product/charm-bracelet-hq-gif.gif')}}" alt="Necklace 1">

					</div>
					</div>
					<div class="col-lg-7 col-7">
					<div class="product-details">
						<h2 class="product-title">Custom High Quality Charm Bracelet</h2>
						
						<div class="product-price">Rs. {{$cart->price}}</div>
					</div>
					</div>
					</div>
				</div>
			</div>

		@endif
		
		@if($cart->product_type==4)

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="product-card">
					<div class="row">
					<div class="col-lg-5 col-5">
					<div class="checkout-product-image">
						

					<img src="{{ asset('userassets/images/product/charm-necklace-cart.gif')}}" class="prouct" alt="Necklace 1">

					</div>
					</div>
					<div class="col-lg-7 col-7">
					<div class="product-details">
						<h2 class="product-title">Custom Charm Necklace</h2>
						
						<div class="product-price">Rs. {{$cart->price}}</div>
					</div>
					</div>
					</div>
				</div>
			</div>

		@endif
		
		@if($cart->product_type==5)

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="product-card">
					<div class="row">
					<div class="col-lg-5 col-5">
					<div class="checkout-product-image">
						

						<img src="{{ asset('storage/app/public/uploads/giftbox/' . $cart->images) }}" alt="Necklace 1"><br>

					</div>
					</div>
					<div class="col-lg-7 col-7">
					<div class="product-details">
						<h2 class="product-title">{{$cart->title}}</h2>
						
						<div class="product-price">Rs. {{$cart->product_price}}</div>
					</div>
					</div>
					</div>
				</div>
			</div>

		@endif


		@if($cart->product_type==6)

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="product-card">
					<div class="row">
					<div class="col-lg-5 col-5">
					<div class="checkout-product-image">
						

					<img src="{{ asset('userassets/images/product/phone-charm-gif.gif')}}" class="prouct" alt="Necklace 1">

					</div>
					</div>
					<div class="col-lg-7 col-7">
					<div class="product-details">
						<h2 class="product-title">Phone Charm</h2>
						
						<div class="product-price">Rs. {{$cart->price}}</div>
					</div>
					</div>
					</div>
				</div>
			</div>

		@endif
		
		@if($cart->product_type==7)

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="product-card">
					<div class="row">
					<div class="col-lg-5 col-5">
					<div class="checkout-product-image">
						

					<img src="{{ asset('userassets/images/product/watch-charm-gif.gif')}}" class="prouct" alt="Necklace 1">

					</div>
					</div>
					<div class="col-lg-7 col-7">
					<div class="product-details">
						<h2 class="product-title">Watch Charm</h2>
						
						<div class="product-price">Rs. {{$cart->price}}</div>
					</div>
					</div>
					</div>
				</div>
			</div>

		@endif
		
		@if($cart->product_type==8)

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="product-card">
					<div class="row">
					<div class="col-lg-5 col-5">
					<div class="checkout-product-image">
						
						@php
						$images=json_decode($cart->images, true);
						// $images=$images[0];
						if(!empty($images)){
							
							$images=$images[0];
						
							
						}else{
							$images=$product->images;
						}
						@endphp
							<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
							<img src="{{ asset('storage/app/public/uploads/products/' . $images) }}" alt="Necklace 1">
					</div>
					</div>
					<div class="col-lg-7 col-7">
					<div class="product-details">
						<h2 class="product-title">Beaded Bracelet</h2>
						
						<div class="product-price">Rs. {{$cart->product_price + $cart->price}}</div>
					</div>
					</div>
					</div>
				</div>
			</div>

		@endif

		@endforeach

		@endif

				

				
			</div>



			<div class="price-details">
				<div class="checkout-total">
					<p>Price Details</p>
					<table class="table">
						<tr>
							<td>Total MRP (Inclusive Of All Taxes)</td>
							<td>Rs. {{$carttotal->total_price + $customcartprice }}</td>
						</tr>
						<tr>
							<td>Shipping Charges</td>
							<td>@if(!empty($cartdetail) && count($cartdetail) > 0)  @if($carttotal->total_price + $cartdetailbox + $cart_addon_price + $customcartprice < 700) Rs. 50 @else Rs. 0 @endif   @else Rs. 0 @endif </td>
						</tr>


						@if($cart_addon_price)
						<tr>
							<td>Add on Price</td>
							<td>Rs. {{ $cart_addon_price }}</td>
						</tr>
						@endif
						<tr>
							<td>Discount</td>
							<td >Rs. - <span id="discountvalue"></span></td>
						</tr>
						@if($cartdetailbox)
							<tr>
								<td>Giftting</td>
								<td>Rs. {{ $cartdetailbox }}</td>
							</tr>
						@endif
						<tr>	

					
							<td><h4>Total</h4></td>
							@if(!empty($cartdetail) && count($cartdetail) > 0)

					    @php $shippingcharages = 0; @endphp
				   
					    @if($carttotal->total_price + $cartdetailbox + $cart_addon_price + $customcartprice < 700)
						      @php $shippingcharages = 50; @endphp
					    @endif

					@endif

					<td>Rs. <span id="final_value">@if(!empty($cartdetail) && count($cartdetail) > 0) {{$carttotal->total_price + $cartdetailbox + $shippingcharages + $cart_addon_price + $customcartprice}} @else 0 @endif</span></td>
						</tr>
					</table>
				</div>
			</div>
		
			<form id="payment-success-form" action="{{ url('payment-success') }}" method="POST">
    @csrf
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    


				<button type="button" id="pay-button" class="cradial1buttonmain">CLICK TO PAY</button>

			</form>
			</div>
			
		</div>

	</div>
</section>












@endsection


@section('customscript')

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>




<script>

document.addEventListener("DOMContentLoaded", function () {
    const payButton = document.getElementById('pay-button');

    payButton.addEventListener('click', function (e) {
        e.preventDefault();

        // Step 1: Check cart data first
        fetch("{{ url('check-cart') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(checkResponse => {
            if (checkResponse.status === true) {
                // Step 2: Proceed to Razorpay order creation
                fetch("{{ url('create-razorpay-order') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        amount: "{{ $final_amount }}"
                    })
                })
                .then(response => response.json())
                .then(orderData => {
                    var options = {
                        "key": "rzp_live_JS5CQyU4Moxk5d",
                        // "key": "rzp_test_wIYcg8XauTi23G",
                        "amount": orderData.amount,
                        "currency": "INR",
                        "name": "Cradial India",
                        "description": "",
                        "image": "https://cradial.in/userassets/images/cradialicon.png",
                        "order_id": orderData.id,
                        "handler": function (response){
                            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                            document.getElementById('razorpay_signature').value = response.razorpay_signature;
                            document.getElementById('payment-success-form').submit();
                        },
                        "prefill": {
                            "name": "{{ $users->first_name.' '.$users->last_name }}",
                            "email":  "{{ $users->email }}",
                            "contact": "{{ $users->mobile }}",
                        },
                        "theme": {
                            "color": "#ffe6f0"
                        }
                    };

                    var rzp1 = new Razorpay(options);
                    rzp1.open();
                })
                .catch(error => {
                    console.error('Order Creation Error:', error);
                });
            } else {
                // alert(checkResponse.message || "Cart validation failed.");


				Swal.fire({
					icon: 'error',
					title: checkResponse.message,
					// toast: true,
					// position: 'top-end',
					showConfirmButton: false,
					timer: 3000,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.addEventListener('mouseenter', Swal.stopTimer);
						toast.addEventListener('mouseleave', Swal.resumeTimer);
					}
				});
            }
        })
        .catch(error => {
            console.error('Cart Check Error:', error);
        });
    });
});




document.addEventListener("DOMContentLoaded", function () {
	// document.getElementById("removediscount").style.display = "none";
	let hasDiscountCode = {{ session('discount_code') ? 'true' : 'false' }};
	if (hasDiscountCode) {
		applyDiscount(); // Apply discount automatically on page load
	}
});

function applyDiscount() {

let discountCode = @json(session('discount_code', ''));
let discountMessage = document.getElementById("discount-message");
let discountvalue = document.getElementById("discountvalue");

let final_value = document.getElementById("final_value");

if (discountCode === "") {
	discountMessage.textContent = "Please enter a discount code!";
	discountMessage.style.color = "red";
	return;
}

// Send AJAX request
fetch("apply-discount", {
	method: "POST",
	headers: {
		"Content-Type": "application/json",
		"X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
	},
	body: JSON.stringify({ code: discountCode })
})
.then(response => response.json())
.then(data => {
	if (data.success) {
		
		discountvalue.textContent = data.discount_amount;
		
		final_value.textContent = data.final_value;
	

		console.log(data.dis);
		// console.log(data.discount_amount);
		
	} else {
		discountMessage.textContent = "Invalid discount code!";
		discountMessage.style.color = "red";
	}
})
.catch(error => {
	console.error("Error:", error);
	discountMessage.textContent = "Something went wrong, please try again.";
	discountMessage.style.color = "red";
});
}

	</script>
@endsection