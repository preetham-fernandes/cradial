
@extends('admin.master')
@section('title','Order Detail')

@section('content')



<div class="pagetitle">
  <h1>Order Detail</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Order Detail</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              
                   <div class="addresspart">
                        
                       <div class="row">
                            <div class="col-md-6 col-6">
                            <div class="">
                                <h2>{{ $users->first_name.' '.$users->last_name }}</h2>
                                <p>Order ID: {{ $orders->order_no }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-6">
                            <div class="">
                                @if($orders->status==5)
                                <a href="javascript:void(0)" class="btn-cancelorder">Cancelled</a>
                                @else
                                <a href="{{ route('cancelledorder', ['order_id' => $orders->id]) }}" class="btn-cancelorder">Cancel Order</a>
                                @endif
                            </div>
                        </div>
                        
                        
                        <div class="col-lg-12">
                            <div class="addressdetial">
                                <table>
                                    <tr>
                                        <td>Address:</td>
                                        <td> {{ $users->address .' '. $users->pincode }} </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>Phone:</td>
                                        <td>{{ $users->mobile }}</td>
                                    </tr>
                                    <tr>
                                        <td>Email ID:</td>
                                        <td>{{ $users->email}}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                       </div>
                   </div>
                    
                    
                    <div class="orderdetail">
                        <div class="row">
                            <div class="col-6">
                                <h2>Summary Order</h2>
                            </div>
                            <div class="col-6"></div>
                        </div>
                        
                        
                        <div class="table-responsive">
                        
                        <table class="table table-borderless">
                          
                            <tbody>
                                
                            @if(!empty($orderdetail))

							@foreach($orderdetail as $od)
                                
                            <tr>
                                <td class="">
                                    
                                    @if($od->product_type==1)
											
									@php
									$images="";
									$images=json_decode($od->images, true);

									if(!empty($od->thumbnail)){
										
										$thumbnail=json_decode($od->thumbnail, true);
										$images=$thumbnail[0];
										
									}else{
										$images=$images[0];
									}

									@endphp
									
											
                                    <div class="pdetail">
                                    <div class="d-flex">
                                        @if($od->original_image)
													<img src="{{ asset('storage/app/public/uploads/products/' . $od->original_image) }}" class="prouct" style="width:80px; margin-right:20px">
												@else
													<img src="{{ asset('storage/app/public/uploads/products/' . $images) }}" class="prouct" alt="Necklace 1" style="width:80px; margin-right:20px">
												@endif
												<div>
                                        <h6>{{$od->title}}</h6>
                                        <span>{{$od->subtitle}}</span><br>
                                        <hr>
                                        @if(!empty($od->varient_title))
                                        <span>Varient: {{$od->varient_title}}</span><br>
                                        @else
                                        <span>Varient: {{$od->bead_size}}</span><br>
                                        
                                        @endif
                                        <span>Colour:</span><br>
                                        <span style="background:{{$od->color_code}}; width:20px; height:20px; display:block; border-radius:20px"></span>
                                        <span >{{$od->color_code}}</span><br>

                                        


                                        </div>
                                    </div>
                                   
                                    </div>
                                    
                                    @endif
                                    
                                    
                                    @if($od->product_type==2)
                                     <div class="pdetail">
                                    <div class="d-flex">
                                        <img src="{{ asset('userassets/images/product/charm-bracelet-gif.gif')}}" alt="Necklace 1" style="width:80px; margin-right:20px">
                                        <div>
                                            
                                        <h6>Charm Bracelet</h6>
                                        <span>{{$od->agegroup}}</span><br>
                                        <span>{{$od->handSize}}</span><br>
                                    <button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},2)" >View</button>
                                        </div>
                                       
                                    </div>
                                    </div>
                                    
                                    @endif
                                    
                                    @if($od->product_type==3)
                                     <div class="pdetail">
                                    <div class="d-flex">
                                        <img src="{{ asset('userassets/images/product/charm-bracelet-hq-gif.gif')}}" alt="Necklace 1" style="width:80px; margin-right:20px">
                                        <div>
                                            
                                        <h6>High Quality Charm Bracelet</h6>
                                        <span>{{$od->agegroup}}</span><br>
                                        <span>{{$od->handSize}}</span><br>
                                    <button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},3)" >View</button>
                                        </div>
                                       
                                    </div>
                                    </div>
                                    
                                    @endif
                                    
                                    @if($od->product_type==4)
                                     <div class="pdetail">
                                    <div class="d-flex">
                                         <img src="{{ asset('userassets/images/product/charm-necklace-cart.gif')}}" alt="Necklace 1" style="width:80px; margin-right:20px">
                                        
                                        <div>
                                            
                                        <h6>Charm Necklace</h6>
                                    <button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},4)" >View</button>
                                        </div>
                                       
                                    </div>
                                    </div>
                                    
                                    @endif
                                    
                                    
                                    @if($od->product_type==5)
                                     <div class="pdetail">
                                    <div class="d-flex">
                                        <img src="{{ asset('storage/app/public/uploads/giftbox/' . $od->images)}}" alt="Necklace 1" style="width:80px; margin-right:20px">
                                         
                                         <div>
                                         <h6>{{$od->title}}</h6>
                                    <button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},5)" >View</button>
                                             
                                         </div>
                                       
                                    </div>
                                    </div>
                                    
                                    @endif
                                    
                                 
                                    
                                    @if($od->product_type==6)
                                     <div class="pdetail">
                                    <div class="d-flex">
                                          <img src="{{ asset('userassets/images/product/phone-charm-gif.gif')}}" alt="Necklace 1" style="width:80px; margin-right:20px">
                                         
                                         
                                         <div>
                                             
                                         <h6> Phone Charm</h6>
                                    <button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},6)" >View</button>
                                         </div>
                                       
                                    </div>
                                    </div>
                                    
                                    @endif
                                    
                                    @if($od->product_type==7)
                                     <div class="pdetail">
                                    <div class="d-flex">
                                        <img src="{{ asset('userassets/images/product/watch-charm-gif.gif')}}" alt="Necklace 1" style="width:80px; margin-right:20px">
                                         
                                         <div>
                                             
                                         <h6>Watch Charm</h6>
                                    <button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},7)" >View</button>
                                         </div>
                                       
                                    </div>
                                    </div>
                                    
                                    @endif
                                    
                                    @if($od->product_type==8)
                                     <div class="pdetail">
                                    <div class="d-flex">
                                        
                                    
                                        <img src="{{ asset('userassets/images/product/beaded-bracelet-gif.gif')}}" alt="Necklace 1" style="width:80px; margin-right:20px"><br>
                                         
                                         <div>
                                             
                                         <h6>{{$od->title}}</h6>
                                          <span>Bead size: {{$od->bead_size}}</span><br>
                                    <button type="button" class="viewcharms" onclick="viewproduct({{$od->id}},8)" >View</button>
                                         </div>
                                       
                                    </div>
                                    </div>
                                    
                                    @endif
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                </td>
                                
                                <td>
                                    Rs.{{$od->price}}  
                                </td>
                                <td>
                                    X {{$od->quantity}}
                                </td>
                                <td>Rs. {{$od->price * $od->quantity + $od->addon_chain_price}}</td>
                            </tr>
                            
                            @endforeach
                            @endif
                            
                            
                            
                        
                             
                            </tbody>
                          </table>
                          
                          
                          <table class="table table-borderless" style="margin-top:20px">
                          
                            <tbody>
                                
                            
                            
                            
                            
                            <tr>
                                <td colspan="2">
                                    <h6>Subtotal:</h6>
                                </td>
                                <td colspan="2"><span>Rs. {{ $orders->amount }}</span></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <h6>Shipping Charges:</h6>
                                </td>
                                <td colspan="2"><span>Rs. {{ $orders->shipping_charges }}</span></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <h5>Total:</h5>
                                </td>
                                <td colspan="2"><span>Rs. {{ $orders->amount }}</span></td>
                            </tr>
                             
                            </tbody>
                          </table>
                        </div>
                    </div>

            </div>
          </div>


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




@endsection


@section('customscript')
    <script>

function viewproduct(orderid,type){
		
	// alert(id);
	
	$('#viewdata').empty();
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': "{{ csrf_token() }}"
		}
	});
	$.ajax({
		url: "{{ route('viewadminorderproductdata') }}", 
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


