@extends('master')
@section('title', 'Cart')

@section('customstyle')

<style>
	/* #viewproduct .modal-dialog {
  max-height: 50vh; 
  
}

#viewproduct .modal-content {
  height: 50vh;
  
} */
.charmnecklace .charm-slot{
	border: none;;
}

.phonecharmcustomise {

    height: 245px;
}
.phonecharm-place {
    /* top: 68%; */
top: 60%;
    left: 0;
    position: absolute;
    width: 80px;
    height: 90px;
    border: none;
}

.cart-progress {
  position: relative;
  width: 100%;
  max-width: 600px;
}

.incdecprice {
  width: 100%;
  height: 20px;
}

.tooltip {
	position: absolute;
    /* top: -30px; */
    transform: translateX(-50%);
    border-radius: 4px;
    white-space: nowrap;
    font-size: 14px;
}

.necklacecustomise {
  position: relative;
  width: 100%;
  max-width: 285px;
  margin: 10% auto;
  margin-bottom: 80px;
}
.charmnecklace .charm-slot{
    border: none !important;
}

</style>
@endsection

@section('content')

<div class="container">
	<div class="row">
		<div class="col-lg-12">
			<div class="cart-progress">
				<p>Add stuff worth Rs. 700 to unlock free shipping</p>
				
				@php 
				

				
				$shippingcharages = 0; $customcartprice=0; $sliderprice=0; @endphp

				
				@if(!empty($cartdetail) && count($cartdetail) > 0)
					@foreach($cartdetail as $cart)
						@php
							$customcartprice += $cart->price;
						@endphp
					@endforeach
					@if($carttotal->total_price + $cartdetailbox + $cart_addon_price + $customcartprice <= 700)
							@php 
					
							$shippingcharages = 50; @endphp
					@endif
					@php 
                       $sliderprice = $carttotal->total_price + $cartdetailbox + $cart_addon_price + $shippingcharages + $customcartprice;
					@endphp
				@endif




				<progress 
    id="file" 
    class="incdecprice" 
    value="{{ min($sliderprice, 700) }}" 
    max="700" 
    data-actual="{{ $sliderprice }}">
</progress>
<div class="tooltip" id="tooltipid">Rs. {{ $sliderprice }}</div>

			</div>
		</div>
	</div>
</div>

<section class="cart-section">
	<div class="container">
		<h2 class="text-start mb-3">My Bag</h2>

		@if(!empty($cartdetail))
		@foreach($cartdetail as $cart)

		@php 

		$card_and_box = DB::table('tbl_cart_detail')
										->where('cart_id', $cart->id)
										->get();

										
											
		@endphp


		@if($cart->product_type==1)

		


		<div class="row">
			<div class="col-lg-6 col-sm-5 col-3">
				<div class="cart-item">
				@php
				$images="";
                $images=json_decode($cart->images, true);

                if(!empty($cart->thumbnail)){
                    
					$thumbnail=json_decode($cart->thumbnail, true);
                    $images=$thumbnail[0];
					
				}else{
                    $images=$images[0];
                }

				@endphp
				<a href="{{ route('detail',['slug' => $cart->slug]) }}" >
					@if($cart->original_image)

						<img src="{{ asset('storage/app/public/uploads/products/' . $cart->original_image) }}" class="prouct" alt="Necklace 1">
					@else

						<img src="{{ asset('storage/app/public/uploads/products/' . $images) }}" class="prouct" alt="Necklace 1">

					@endif
				</a>

					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-9">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>{{$cart->title}}</h4>
						<p class="subtitle">{{$cart->subtitle}}</p>
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cart->product_price}}</p>
						@if(!empty($cart->varient_title))
						<p class="varient_id" >varient: {{$cart->varient_title}}</p>
						@endif
						
						@if(!empty($cart->varient_id))
							<input type="hidden" name="varient_id" value="{{$cart->varient_id}}">
						@endif
						<div class="quantity webview" data-id="{{$cart->id}}"> <!-- Assume data-id is the product ID -->
							<button type="button" class="dbdecrement">-</button>
							<span class="quantity-value">{{$cart->quantity}}</span>
							<button type="button" class="dbincrement">+</button>
						</div>
					</div>
					<div class="d-flex mobcart">
						<!-- @if($card_and_box->isEmpty())
							<button type="button" class="add-gift-box-btn" onclick="addgiftbox({{$cart->id}})" >Add A Gift Box</button> &nbsp;
						@endif -->
						<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
							<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
						</a>


						<div class="quantity mobview" data-id="{{$cart->id}}"> <!-- Assume data-id is the product ID -->
							<button type="button" class="dbdecrement">-</button>
							<span class="quantity-value">{{$cart->quantity}}</span>
							<button type="button" class="dbincrement">+</button>
						</div>
					</div>
				</div>
			</div>
		</div>

		@endif



		@if($cart->product_type==2)
		<div class="row">
			<div class="col-lg-6 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					<img src="{{ asset('userassets/images/product/charm-bracelet-gif.gif')}}" alt="Necklace 1"><br>
					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>Custom Charm Bracelet</h4>
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cart->price}}</p>
						<!-- <div class="quantity">

							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->
						<button type="button" class="viewcharms" onclick="viewproduct({{$cart->id}},2)" >View</button>
					</div>
					<!-- @if($card_and_box->isEmpty())
						<button class="add-gift-box-btn"  onclick="addgiftbox({{$cart->id}})">Add A Gift Box</button> &nbsp;
					@endif -->
					<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>

		@endif


		@if($cart->product_type==3)
		<div class="row">
			<div class="col-lg-6 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					<img src="{{ asset('userassets/images/product/charm-bracelet-hq-gif.gif')}}" alt="Necklace 1">
					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>Custom High Quality Charm Bracelet</h4>
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cart->price}}</p>
						<!-- <div class="quantity">

							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->

						<button type="button" class="viewcharms" onclick="viewproduct({{$cart->id}},3)" >View</button>
					</div>
					<!-- @if($card_and_box->isEmpty())
						<button class="add-gift-box-btn"  onclick="addgiftbox({{$cart->id}})">Add A Gift Box</button> &nbsp;
					@endif -->
					<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>

		@endif
		
		@if($cart->product_type==4)
		<div class="row">
			<div class="col-lg-6 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					<img src="{{ asset('userassets/images/product/charm-necklace-cart.gif')}}" class="prouct" alt="Necklace 1">
					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>Custom Charm Necklace</h4>
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cart->price}}</p>
						<!-- <div class="quantity">

							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->

						<button type="button" class="viewcharms" onclick="viewproduct({{$cart->id}},4)" >View</button>
					</div>
					<!-- @if($card_and_box->isEmpty())
						<button class="add-gift-box-btn"  onclick="addgiftbox({{$cart->id}})">Add A Gift Box</button> &nbsp;
					@endif -->
					<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>

		@endif
	


		@if($cart->product_type==5)


		<!-- @php 
		echo "<pre>"; print_r($cart);
		@endphp -->

		<div class="row">
			<div class="col-lg-6 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					<!-- <img src="{{ asset('userassets/images/product/charm-bracelet.png')}}" alt="Necklace 1"> -->
					<img src="{{ asset('storage/app/public/uploads/giftbox/' . $cart->images) }}" class="prouct" alt="Necklace 1">
					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>{{$cart->title}}</h4>
						<p class="price">Rs. {{$cart->product_price}}</p>
						

						<button type="button" class="viewcharms" onclick="viewproduct({{$cart->id}},5)" >View</button>
					</div>
					<!-- @if($card_and_box->isEmpty())
						<button class="add-gift-box-btn"  onclick="addgiftbox({{$cart->id}})">Add A Gift Box</button> &nbsp;
					@endif -->
					<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>

		@endif
		
		
		@if($cart->product_type==6)
		<div class="row">
			<div class="col-lg-6 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					<img src="{{ asset('userassets/images/product/phone-charm-gif.gif')}}" class="prouct" alt="Necklace 1">
					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>Phone Charm</h4>
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cart->price}}</p>
						<!-- <div class="quantity">

							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->

						<button type="button" class="viewcharms" onclick="viewproduct({{$cart->id}},6)" >View</button>
					</div>
					<!-- @if($card_and_box->isEmpty())
						<button class="add-gift-box-btn"  onclick="addgiftbox({{$cart->id}})">Add A Gift Box</button> &nbsp;
					@endif -->
					<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>

		@endif


	


		@if($cart->product_type==7)
		<div class="row">
			<div class="col-lg-6 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					<img src="{{ asset('userassets/images/product/watch-charm-gif.gif')}}" class="prouct" alt="Necklace 1">
					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>Watch Charm</h4>
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cart->price}}</p>
						<!-- <div class="quantity">
							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->
						<button type="button" class="viewcharms" onclick="viewproduct({{$cart->id}},7)" >View</button>
					</div>
					<!-- @if($card_and_box->isEmpty())
						<button class="add-gift-box-btn"  onclick="addgiftbox({{$cart->id}})">Add A Gift Box</button> &nbsp;
					@endif -->
					<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>

		@endif
		
		@if($cart->product_type==8)
		<div class="row">
			<div class="col-lg-6 col-sm-5 col-4">
				<div class="cart-item">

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
					<img src="{{ asset('userassets/images/product/beaded-bracelet-gif.gif') }}" class="prouct" alt="Necklace 1">
					
					
				</div>
			</div>
			<div class="col-lg-6 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						<h4>Beaded Bracelet</h4>
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cart->product_price + $cart->price}}</p>
						<!-- <div class="quantity">
							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->

						<button type="button" class="viewcharms" onclick="viewproduct({{$cart->id}},8)" >View</button>
					</div>
					<!-- @if($card_and_box->isEmpty())
						<button class="add-gift-box-btn"  onclick="addgiftbox({{$cart->id}})">Add A Gift Box</button> &nbsp;
					@endif -->
					<a href="{{ route('removecart', ['id' => $cart->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>

		@endif

		<hr>
		
		

		@if(!empty($card_and_box))
		@foreach($card_and_box as $cardbox)
		<div class="row">
			<div class="col-lg-3 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					 @if(!empty($cardbox->card_option))
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Card Option 1">
					 @endif
				</div>
			</div>
			<div class="col-lg-3 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						@if(!empty($cardbox->card_option))
						<h4>Card:  {{$cardbox->card_option}}</h4>
						@endif
						@if(!empty($cardbox->message))
						<h4>Message:  {{$cardbox->message}}</h4>
						@endif
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cardbox->card_value}}</p>
						<!-- <div class="quantity">

							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->
					</div>
				</div>
			</div>
			<div class="col-lg-3 col-sm-5 col-4">
				<div class="cart-item">
					<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
					@if(!empty($cardbox->giftbox_option))
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Gift Box Option 1">
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-sm-7 col-8">
				<div class="cart-item">
					<div class="cart-item-details">
						@if(!empty($cardbox->giftbox_option))
						<h4>Gift Box:  {{$cardbox->giftbox_option}}</h4>
						@endif
					
						<!-- <p>Stainless Steel Necklace</p> -->
						<p class="price">Rs. {{$cardbox->giftbox_value}}</p>
						<!-- <div class="quantity">

							<button>-</button>
							<span>1</span>
							<button>+</button>
						</div> -->
					</div>
					<a href="{{ route('removecardboxandcart', ['id' => $cardbox->id]) }}" class="remove-btn">
						<img src="{{ asset('userassets/images/delete.png') }}" alt="Remove">
					</a>
				</div>
			</div>
		</div>
		<hr>
		@endforeach
		@endif

		@endforeach
		@endif
		

		<div class="discount-container">
			<div class="discount-input">
			<input type="text" id="discountcode" placeholder="Enter discount code" value="{{ session('discount_code') ?? '' }}">
				
			</div>
			<div>
				
				<button type="button" id="removediscount" class="add-discount-btn" ><i class="fa fa-close"></i></button>
			</div>
			<div>
				<button type="button" id="applydiscount" class="add-discount-btn" >Apply</button>
			</div>
		</div>
		<p id="discount-message"></p> 

		<div class="cart-total">
			<p>Price Details</p>
			<table class="table table-borderless">
				<tr>
					<td>Total MRP (Inclusive Of All Taxes)</td>
					<td>Rs. <span id="productprice">{{$carttotal->total_price + $customcartprice}}</span></td>
				</tr>
				

				<tr >
					<td>Shipping Charges</td>
					<td class="shipping"> @if(!empty($cartdetail) && count($cartdetail) > 0)  @if($carttotal->total_price + $cartdetailbox + $cart_addon_price + $customcartprice < 700) Rs. 50 @else Rs. 0 @endif   @else Rs. 0 @endif </td>
				</tr>
			
				
				
				@if($cartdetailbox)
				<tr>
					<td>Gift Box</td>
					<td>Rs. {{ $cartdetailbox }}</td>
				</tr>
				@endif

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
				
				<tr>
					<td>Total</td>
                   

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

		<form method="post" action="{{ route('checkoutlogin') }}">
		@csrf
		<div class="checkbox-container">
			<input type="checkbox" id="agree-checkbox1" name="agreepolicy">
			<label for="agree-checkbox1">I agree to Cradial's <a href="{{ route('allpolicies') }}">Return Policy</a></label>
		</div>


		<div class="">
			<button type="submit" class="cradial1buttonmain">Place Order</button>
		</div>

		</form>

		<!-- Popup -->
		<div class="popup" id="giftBoxPopup">
			<div class="popup-content">
				<span class="close-btn" id="closePopup">&times;</span>
				<form id="cardForm" action="{{ route('cardoptionupdate') }}" method="POST">
				@csrf
				<h3>Card Options:</h3>
				<div class="options" id="cardOptions">
					<div class="option" data-price="20" data-name="Card 1">
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Card Option 1">
						<p>Rs.20</p>
					</div>
					<div class="option" data-price="25" data-name="Card 2">
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Card Option 2">
						<p>Rs.25</p>
					</div>
					<div class="option" data-price="30" data-name="Card 3">
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Card Option 2">
						<p>Rs.30</p>
					</div>
				</div>

				<textarea maxlength="100" name="message" placeholder="Wishing you a very happy birthday!" id="cardMessage"></textarea>

				<h3>Gift Box Options:</h3>
				<div class="options" id="giftBoxOptions">
					<div class="option" data-price="20" data-name="Gift Box 1">
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Gift Box Option 1">
						<p>Rs.20</p>
					</div>
					<div class="option" data-price="30" data-name="Gift Box 2">
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Gift Box Option 2">
						<p>Rs.30</p>
					</div>
					<div class="option" data-price="35" data-name="Gift Box 3">
						<img src="{{ asset('userassets/images/banner/banner-giftbox.png') }}" alt="Gift Box Option 2">
						<p>Rs.35</p>
					</div>
				</div>
				
				<!-- Hidden inputs for selected card -->
				<input type="hidden" id="place_cart_id" name="cart_id">
				<input type="hidden" id="selectedCardName" name="card_option">
				<input type="hidden" id="selectedCardPrice" name="card_value">

				<!-- Hidden inputs for selected gift box -->
				<input type="hidden" id="selectedGiftBoxName" name="giftbox_option">
				<input type="hidden" id="selectedGiftBoxPrice" name="giftbox_value">
	
				<button type="submit" class=" cradial1buttonmain" >Add To Cart</button>

				</form>
			</div>
		</div>

</section>




<div class="modal fade" id="viewproduct" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
	<span class="close-btn " id="closePopup1">×</span>
      <div class="modal-body">
		
			<div id="viewdata"></div>


			

								
      	</div>
     
    </div>
  </div>
</div>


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
<script>

function viewproduct(cartid,type){
		
	// alert(id);
	
	$('#viewdata').empty();
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': "{{ csrf_token() }}"
		}
	});
	$.ajax({
		url: "{{ route('viewcartproductdata') }}", 
		type: 'POST',              
		data: {
			cartid: cartid,
			type:type
		},
		success: function(response) {  
			$('#viewdata').append(response);

			$('#viewproduct').modal('toggle');
		},
		error: function(xhr, status, error) {
			// Handle error response
			console.error('Error:', error);
			alert('An error occurred while processing your request.');
		}
	});

}

$('#closePopup1').click(function(){

	$('#viewproduct').modal('hide');
});

  

document.addEventListener("DOMContentLoaded", function () {


	//   // Event Delegation for dynamically loaded elements
	//   document.addEventListener("click", function (event) {
      

    //      // Click on remove button or the <i> icon inside it
    //      if (event.target.classList.contains("removecharm") || event.target.closest(".removecharm")) {
    //         let slot = event.target.closest(".charm-slot");
    //         if (slot) {
    //             slot.innerHTML = ""; // Remove charm and button
    //         }
    //     }
        
    // });



    // Handle card selection
    document.querySelectorAll("#cardOptions .option").forEach(option => {
        option.addEventListener("click", function () {
            let price = this.getAttribute("data-price");
            let name = this.getAttribute("data-name");

            // Update hidden input fields for card selection
            document.getElementById("selectedCardName").value = name;
            document.getElementById("selectedCardPrice").value = price;

            // Show selected card details
            // document.getElementById("selectedCardText").innerText = `Selected Card: ${name} - Rs.${price}`;
        });
    });

    // Handle gift box selection
    document.querySelectorAll("#giftBoxOptions .option").forEach(option => {
        option.addEventListener("click", function () {
            let price = this.getAttribute("data-price");
            let name = this.getAttribute("data-name");

            // Update hidden input fields for gift box selection
            document.getElementById("selectedGiftBoxName").value = name;
            document.getElementById("selectedGiftBoxPrice").value = price;

            // Show selected gift box details
            // document.getElementById("selectedGiftBoxText").innerText = `Selected Gift Box: ${name} - Rs.${price}`;
        });
    });
});


document.addEventListener("DOMContentLoaded", function () {
	// console.log('eedede');
	
	

	// Function to update quantity
	function updateQuantity(button) {
		let quantityContainer = button.closest(".quantity");
		let quantitySpan = quantityContainer.querySelector(".quantity-value");
		let productId = quantityContainer.getAttribute("data-id");
		let currentQuantity = parseInt(quantitySpan.textContent, 10);
		let isIncrement = button.classList.contains("dbincrement");
		let final_value = document.getElementById("final_value");
		let incdecpriceprogress = document.querySelector(".incdecprice");
		let shipping = document.querySelector(".shipping");
		let tooltipprogress = document.querySelector(".cart-progress .tooltip");
        // console.log(tooltipprogress);
		 const varient_id = document.querySelector('input[name="varient_id"]');
     const varient_id_value = varient_id ? varient_id.value : null;
 
		let newQuantity = isIncrement ? currentQuantity + 1 : Math.max(1, currentQuantity - 1);

		// Update UI immediately
		quantitySpan.textContent = newQuantity;
		// console.log(newQuantity);
		

		// Send AJAX request to Laravel
		fetch("update-quantity", {
			method: "POST",
			headers: {
				"Content-Type": "application/json",
				"X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
			},
			body: JSON.stringify({
				id: productId,
				quantity: newQuantity,
				varient_id:varient_id_value
			})
		})
		.then(response => response.json())
		.then(data => {
			// console.log(data);
			
			if (data.success === false) {
            // Revert UI if failed
            quantitySpan.textContent = currentQuantity;



			// console.log(data.available_qty);

                // Update the modal text
                document.querySelector("#stockModal .modal-body p").innerHTML = 
                    `We have only <strong>${data.message}</strong> of those available right now`;

                // Show the modal using Bootstrap 5's modal method
                var myModal = new bootstrap.Modal(document.getElementById('stockModal'));
                myModal.show();


            // Show SweetAlert2 error popup
            // Swal.fire({
            //     icon: 'error',
            //     title: 'Error',
            //     text: data.message || 'Error updating quantity'
            // });

            return;
        }

  
			final_value.textContent = data.final_value;
			productprice.textContent = data.productprice;
			tooltipprogress.textContent = 'Rs. '+data.slidval;
			incdecpriceprogress.setAttribute("value", data.slidval);

			if (data.productprice > 700) {
				shipping.textContent = "Rs.0";
			} else {
				shipping.textContent = "Rs.50";
			}

			// Check discount code
			if (data.has_discount) {
				applyDiscount();
			}
		})
		.catch(error => {
			console.error("Error:", error);
			quantitySpan.textContent = currentQuantity; // Revert UI if failed
		});
	}

	// Function to attach event listeners
	function initializeQuantityButtons() {
		document.querySelectorAll(".dbincrement, .dbdecrement").forEach(button => {
			// console.log("Button clicked:", this.classList);
			button.addEventListener("click", function () {
				
				updateQuantity(this);

			});
		});
	}

	// Initialize on page load
	initializeQuantityButtons();
});


document.addEventListener("DOMContentLoaded", function () {
	document.getElementById("removediscount").style.display = "none";
	let hasDiscountCode = {{ session('discount_code') ? 'true' : 'false' }};
	if (hasDiscountCode) {
		applyDiscount(); // Apply discount automatically on page load
	}
});

document.getElementById("applydiscount").addEventListener("click", function () {
    applyDiscount(); // Also apply discount when the button is clicked
});

document.getElementById("removediscount").addEventListener("click", function () {
    
	fetch("remove-discount", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
        },
        // body: JSON.stringify({ code: discountCode })
    })
    .then(response => response.json())
    .then(data => {
        // if (data.success) {
        //     discountMessage.textContent = "Remove Discount successfully";
        //     discountMessage.style.color = "green";
            
        // } else {
        //     discountMessage.textContent = "Invalid discount code!";
        //     discountMessage.style.color = "red";
        // }
		location.reload();
		
    })
    .catch(error => {
        console.error("Error:", error);
        discountMessage.textContent = "Something went wrong, please try again.";
        discountMessage.style.color = "red";
    });

	
});

function applyDiscount() {

    let discountCode = document.getElementById("discountcode").value.trim();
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
            discountMessage.textContent = "Discount applied successfully! You saved Rs." + data.discount_amount;
            discountMessage.style.color = "green";
            discountvalue.textContent = data.discount_amount;
            final_value.textContent = data.final_value;
			document.getElementById("removediscount").style.display = "block";

			// console.log(data.dis);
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



function addgiftbox(cartid){
	const giftBoxPopup = document.getElementById('giftBoxPopup');
	giftBoxPopup.style.display = 'flex';

	const place_cart_id = document.getElementById('place_cart_id');
	place_cart_id.value = cartid;

}

const progress = document.getElementById('file');
const tooltip = document.getElementById('tooltipid');

function updateTooltip() {
  const max = parseInt(progress.max);
  const actualValue = parseInt(progress.dataset.actual); // Real value, even if > max

  // Tooltip position: cap at 100%
  const percent = Math.min((actualValue / max) * 100, 100);

  // Position tooltip
  tooltip.style.left = `calc(${percent}% - 20px)`;

  // Show actual value
  tooltip.textContent = `Rs. ${actualValue}`;
}

updateTooltip();


</script>


@endsection