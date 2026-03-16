@extends('master')
@section('title', 'Order status')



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

.beadbrdrem{
    border:none !important;
}
</style>
@endsection

@section('content')





<section class="checkout-section">
	<div class="container">
		<div class="order-summary">
			<div class="row">
				
					<div class="col-lg-12 col-sm-12 col-12">
					<a href="{{ url('/go-back') }}" class="bacnkbtn">< back</a>
					<div class="orderstatus-welcome-section">
						<img src="{{ asset('userassets/images/icon/Cart-Icon.png') }}" alt="Order Status">
						<h1>Orders</h1>
					</div>
				</div>
			</div>
			

			<!-- <div class="row"> -->
			@if(!empty($orders) && count($orders)>0)

			@foreach($orders as $o)

			@php

				
								$orderdetail = DB::table('tbl_order_details')
									->leftJoin('tbl_products', 'tbl_order_details.product_id', '=', 'tbl_products.id')
									->leftJoin('tbl_giftbox', 'tbl_order_details.product_id', '=', 'tbl_giftbox.id')
									->leftJoin('tbl_product_varients', 'tbl_order_details.varient_id', '=', 'tbl_product_varients.id')
									->select(
										'tbl_order_details.*',
										'tbl_products.thumbnail',
										'tbl_products.images',
										'tbl_products.color_code',
										'tbl_products.subtitle',
										'tbl_products.slug',
										'tbl_product_varients.original_image',
										'tbl_product_varients.varient_title',
										'tbl_giftbox.giftbox_title',
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.final_price
												ELSE tbl_products.price 
											END as product_price
										'),
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.giftbox_title
												ELSE tbl_products.title 
											END as title
										'),
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.thumbnail
												ELSE tbl_products.images 
											END as images
										')
									)
									->where('tbl_order_details.order_id', $o->id)
									->get();
								
				

			@endphp
			<div class="orderdetail" style="margin-bottom: 20px;">
				<div class="orderdetailbox1">
					<div class="product-list">
						<div class="row">
							
							@if(!empty($orderdetail))

							@foreach($orderdetail as $od)
							
						
							<div class="col-md-6 col-12">
								<div class="product-card">
									<div class="row">
										<div class="col-4">

											@if($od->product_type==1)
											
											@php
											
											$images="";
											if(!empty($od->images)){
											$images=json_decode($od->images, true);

											if(!empty($od->thumbnail)){
												
												$thumbnail=json_decode($od->thumbnail, true);
												$images=$thumbnail[0];
												
											}else{
												$images=$images[0];
											}
											}
											
											

											@endphp

											<div class="product-image">
												@if($od->original_image)
													<img src="{{ asset('storage/app/public/uploads/products/' . $od->original_image) }}" class="prouct" alt="Necklace 1">
												@else
													<img src="{{ asset('storage/app/public/uploads/products/' . $images) }}" class="prouct" alt="Necklace 1">
												@endif
											</div>

											@endif

											@if(!empty($od->product_type) && $od->product_type==2)
											<div class="product-image">
												<img src="{{ asset('userassets/images/product/charm-bracelet-gif.gif')}}" alt="Necklace 1"><br>
											</div>
											@endif
											
											@if(!empty($od->product_type) && $od->product_type==3)
											<div class="product-image">
												<img src="{{ asset('userassets/images/product/charm-bracelet-hq-gif.gif')}}" alt="Necklace 1">
											</div>
											@endif
											
											@if(!empty($od->product_type) && $od->product_type==4)
											<div class="product-image">
												<img src="{{ asset('userassets/images/product/charm-necklace-cart.gif')}}" class="prouct" alt="Necklace 1">
											</div>
											@endif
											
											@if(!empty($od->product_type) && $od->product_type==5)
											<div class="product-image">
												<img src="{{ asset('storage/app/public/uploads/giftbox/' . $od->images) }}" class="prouct" alt="Necklace 1">
											</div>
											@endif
											
											@if(!empty($od->product_type) && $od->product_type==6)
											<div class="product-image">
												<img src="{{ asset('userassets/images/product/phone-charm-gif.gif')}}" class="prouct" alt="Necklace 1">
											</div>
											@endif
											
											@if(!empty($od->product_type) && $od->product_type==7)
											<div class="product-image">
												<img src="{{ asset('userassets/images/product/watch-charm-gif.gif')}}" class="prouct" alt="Necklace 1">
											</div>
											@endif
											
											@if(!empty($od->product_type) && $od->product_type==8)
											<div class="product-image">
												
											@php
											$images=json_decode($od->images, true);
											// $images=$images[0];
											if(!empty($images)){
												
												$images=$images[0];
											
												
											}else{
												$images=$od->images;
											}
											@endphp
												<!-- <img src="necklace.jpg" alt="Sunflower Necklace"> -->
												<img src="{{ asset('userassets/images/product/beaded-bracelet-gif.gif') }}" class="prouct" alt="Necklace 1">
												
											</div>
											@endif

											

											

											



										</div>
										<div class="col-8">
											<div class="order-details">
												@if(!empty($od->product_type) && $od->product_type==1)
												<h2 class="product-title">{{$od->title}}</h2>
												<p class="product-subtitle">{{$od->subtitle}}</p>

  @if(!empty($od->varient_title))
												<span>Varient: {{$od->varient_title}}</span><br>
                                        @else
                                        <span>Varient: {{$od->bead_size}}</span><br>
                                        
                                        @endif
												<span>Colour:</span><br>
												<span style="background:{{$od->color_code}}; width:20px; height:20px; display:block; border-radius:20px"></span>
												<span >{{$od->color_code}}</span><br>
												<span>Quantity:</span> {{$od->quantity}}<br>
												

												@endif
												@if($od->product_type==2)
												<h2 class="product-title">Charm Bracelet</h2>
												    <span>{{$od->agegroup}}</span><br>
                                        <span>{{$od->handSize}}</span><br>

													<button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},2)" >View</button>
												@endif
												@if($od->product_type==3)
												<h2 class="product-title">High Quality Charm Bracelet</h2>
												    <span>{{$od->agegroup}}</span><br>
                                        <span>{{$od->handSize}}</span><br>
												<button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},3)" >View</button>
												@endif
												@if($od->product_type==4)
												<h2 class="product-title">Charm Necklace</h2>
												<button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},4)" >View</button>
												@endif
												@if($od->product_type==5)
												<h2 class="product-title">{{$od->giftbox_title}}</h2>
												<button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},5)" >View</button>
												@endif
												@if($od->product_type==6)
												<h2 class="product-title">Phone Charm</h2>
												<button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},6)" >View</button>
												@endif
												@if($od->product_type==7)
												<h2 class="product-title">Watch Charm</h2>
												

												<button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},7)" >View</button>
												@endif

												@if($od->product_type==8)
													<h2 class="product-title">{{$od->title}}</h2>
<span>Bead size: {{$od->bead_size}}</span><br>
												<button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},8)" >View</button>
												@endif

												
											</div>
										</div>
									</div>
								</div>
							</div>
							@endforeach
							@endif
							
						</div>
					</div>
				
					<p class="orderstatus"><img src="{{ asset('userassets/images/icon/Checklist_11zon.png') }}" > Order status :<span> 
						
					@if($o->status==1) "Placed" @endif 
					@if($o->status==2) "Packed" @endif 
					@if($o->status==3) "Pickup" @endif 
					@if($o->status==4) "Delivered" @endif 
				
					</span></p>
				</div>
				<div class="orderdetailbox2">
				<div class="custom-toggle-container order-more-details">
					<button type="button" class="custom-toggle-btn">
						<span class="toggle-title">More Details</span>
						<i class="fa fa-chevron-down toggle-icon"></i>
					</button>

					<div class="toggle-content" style="display: none;">
						<div class="order-price-details">
							<div class="row">
								<div class="col-md-6 col-12"></div>
								<div class="col-md-6 col-12">
									<table class="table">
										<tr><td>Price Details : </td><td></td></tr>
										<tr><td>Total MRP (Inclusive Of All Taxes) :</td><td>Rs.{{ $o->amount - $o->shipping_charges }}</td></tr>
										<tr><td>Shipping Charges :</td><td>Rs.{{ $o->shipping_charges }}</td></tr>
										<tr><td><h5>TOTAL :</h5></td><td><strong>Rs.{{ $o->amount }}</strong></td></tr>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			</div>
			@endforeach

			@else
			
				<div class="text-center">
					<h2> No Orders  </h2>
				</div>
			
			@endif

	<hr>

		


	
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



		</div>

	</div>
</section>












@endsection



@section('customscript')
<script>
	class ToggleDetails {
		constructor() {
			const toggleContainers = document.querySelectorAll('.custom-toggle-container');

			toggleContainers.forEach(container => {
				const button = container.querySelector('.custom-toggle-btn');
				const content = container.querySelector('.toggle-content');
				const icon = container.querySelector('.toggle-icon');

				if (button && content && icon) {
					button.addEventListener('click', () => {
						const isVisible = content.style.display === 'block';
						content.style.display = isVisible ? 'none' : 'block';
						icon.classList.toggle('rotate-up', !isVisible);
					});
				}
			});
		}
	}

	// Initialize when DOM is ready
	document.addEventListener('DOMContentLoaded', () => {
		new ToggleDetails();
	});



	
function viewproduct(orderid,type){
		
	// alert(id);
	
	$('#viewdata').empty();
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': "{{ csrf_token() }}"
		}
	});
	$.ajax({
		url: "{{ route('vieworderproductdata') }}", 
		type: 'POST',              
		data: {
			orderid: orderid,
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


</script>



@endsection