@extends('master')
@section('title', 'Make Charm Necklace')

@php

if(!empty($cartdata)){
    
    $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array

    $nonChainCharms = array_filter($productdescription, function ($charm) {
        return $charm['charm_type'] !== 'chain';
    });

    
    $nonChainCount= $no_of_charms = count($nonChainCharms);



    $chainCharm = array_filter($productdescription, function ($charm) {
        return $charm['charm_type'] === 'chain';
    });

    // If a chain exists, proceed

    $chainCharm = reset($chainCharm); // Get the first matching chain charm

    // Fetch the chain details from the database
    $braceletcartchain = DB::table('tbl_charm_necklace_chains')->where('id', $chainCharm['charm_id'])->first();


   // print_r($braceletcartchain);

    foreach ($productdescription as $pro) {
                if ($pro['charm_type'] == 'charms') {

                    // echo $pro['charm_id'];
                    // echo "<br>";
                    // Fetch multiple charm images based on charm_id
                    $braceletImages = DB::table('tbl_charm_necklace_product')
                        ->where('id', $pro['charm_id'])
                        ->first(); // Convert to an array
                    
                        $braceletImg[]=$braceletImages->image;
                        $braceletId[]=$braceletImages->id;
                       
                    // Ensure we have enough images
                }
                
                
            }


}




@endphp

@section('customstyle')
<!-- Include Swiper styles -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<style>
    @if(!empty($braceletImg))
      .necklacecustomise .removecharm{
        left: -16px;
      }

    @endif
    </style>
@endsection

@section('content')
<form action="{{ route('addtocart') }}" method="POST" id="charmnecklaceform">
@csrf
    <section class="category-section">
        <div class="container">
            <div class="charm-section-heading text-center mt-3 mb-3">
                <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                <h2>{{$no_of_charms}} Charm Necklace</h2>
                <p class="mb-0">Rs. {{$price}}</p>
                <img class="img-2" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt=""
                    style="transform: scaleY(-1);">
            </div>
            <div class="product-about row">
                <div class="col-sm-12 col-lg-5 col-12 ">

                <input type="hidden" name="product_type" value="4">
           

                @if(!empty($cartdata))
                <input type="hidden" name="no_of_charms" value="{{$nonChainCount}}">
                <input type="hidden" name="cart_id" value="{{$cartdata->id}}" >
                @else
                <input type="hidden" name="no_of_charms" value="{{$no_of_charms}}">
                @endif

             

                    <div class="necklacecustomise">
                        <!-- <img class="necklace-img" src="{{ asset('userassets/images/customecategory/necklace.png') }}" alt="chain"> -->
                        <div class="chain-slot">

                        @if(!empty($cartdata))
                            
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletcartchain->chain_png) }}" class="chain-img ">
                            <input type="hidden" name="charm_id[]" value="{{$braceletcartchain->id}}">
                            <input type="hidden" name="charm_type[]" value="charms">

                        @endif


                        </div>
                       @if($no_of_charms==9)
                        <div class="charmnecklace charm-place1">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                            </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place2">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place3">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[2]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[2]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place4">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[3]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[3]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place5">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[4]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[4]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place6">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[5]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[5]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place7">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[6]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[6]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place8">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[7]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[7]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place9">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[8]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[8]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>

                        @endif
                       
                        @if($no_of_charms==3)
                        
                        <div class="charmnecklace charm-slot charm-place3-1">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                            </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place3-2">
                        @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                            </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place3-3">
                        @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[2]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[2]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                            </div>
                            @endif
                        </div>
                    

                        @endif


                        @if($no_of_charms==1)
                        
                        <div class="charmnecklace charm-slot charm-place1-1">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                    
                    

                        @endif

                        @if($no_of_charms==2)
                        
                        <div class="charmnecklace charm-slot charm-place2-1">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        
                        <div class="charmnecklace charm-slot charm-place2-2">
                        @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                    

                        @endif


                      
                        @if($no_of_charms==4)
                        
                        <div class="charmnecklace charm-slot charm-place4-1">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place4-2">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place4-3">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[2]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[2]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place4-4">
                            @if(empty($braceletImg))
                            <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[3]) }}" class="necklace-img">
                            <input type="hidden" name="charm_id[]" value="{{$braceletId[3]}}">
                            <input type="hidden" name="charm_type[]" value="charms">
                            <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                    

                        @endif


                        @if($no_of_charms==5)
                   
                        <div class="charmnecklace charm-slot charm-place5-1">
                            @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                                <div class="addcharmtext charm-slot filled">
                                <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                                </div>
                                </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place5-2">
                            @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else 
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                            </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place5-3">
                            @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[2]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[2]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                            </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place5-4">
                            @if(empty($braceletImg))
                             <p class="addcharmtext charm-slot "></p>
                            @else
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[3]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[3]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                            </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place5-5">
                            @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                            <div class="addcharmtext charm-slot filled">
                                <div class="charm-slot-content">
                                    <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[4]) }}" class="necklace-img">
                                    <input type="hidden" name="charm_id[]" value="{{$braceletId[4]}}">
                                    <input type="hidden" name="charm_type[]" value="charms">
                                    <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                                </div>
                            </div>
                            @endif
                        </div>
                    

                        @endif


                        @if($no_of_charms==6)
                        
                        <div class="charmnecklace charm-slot charm-place6-1">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                               <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                               </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place6-2">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place6-3">
                             @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[2]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[2]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place6-4">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[3]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[3]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace charm-slot charm-place6-5">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[4]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[4]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div >
                        <div class="charmnecklace charm-slot charm-place6-6">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[5]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[5]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                    

                        @endif
                        


                        @if($no_of_charms==7)
                   
                   <div class="charmnecklace charm-place1">
                             @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                   </div>
                   <div class="charmnecklace charm-place2">
                   @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                   </div>
                   <div class="charmnecklace charm-place3">
                   @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[2]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[2]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                   </div>
                   <div class="charmnecklace charm-place4">
                   @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[3]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[3]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                   </div>
                   <div class="charmnecklace charm-place5">
                            @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[4]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[4]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                   </div>
                   <div class="charmnecklace charm-place6">
                   @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[5]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[5]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                   </div>
                   <div class="charmnecklace charm-place7">
                   @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[6]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[6]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                   </div>
               

                   @endif
                        
                   
                   @if($no_of_charms==8)
                   
                   <div class="charmnecklace  charm-place8-1">
                   @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot"></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[0]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[0]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place8-2">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[1]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[1]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place8-3">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[2]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[2]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div></div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place8-4">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[3]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[3]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place8-5">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[4]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[4]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div >
                        <div class="charmnecklace  charm-place8-6">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[5]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[5]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place8-7">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[6]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[6]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
                        <div class="charmnecklace  charm-place8-8">
                        @if(empty($braceletImg))
                                <p class="addcharmtext charm-slot "></p>
                            @else
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletImg[7]) }}" class="necklace-img">
                                <input type="hidden" name="charm_id[]" value="{{$braceletId[7]}}">
                                <input type="hidden" name="charm_type[]" value="charms">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                             </div>
                            @endif
                        </div>
               

                   @endif

                    </div>
                </div>

                <div class="col-sm-12 col-lg-7 col-12 product-details">
                    <ul class="nav nav-tabs justify-content-space-evenly charmnecklacetab" id="charmTabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#charms">Charms</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#chain">Chain</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div id="charms" class="tab-pane fade show active">
                           
                            <div class="charms-grid">
                                

                                    <!-- Category Navigation -->
                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                        <button type="button" class="btn btn-light leftanglebutton me-3" onclick="switchCategory(-1)"><i class="fa fa-angle-left"></i></button>
                                        
                                        <h5 id="categoryName" class="mb-0">
                                            {{ $charmcategory[0]->category_name }}
                                        </h5>
                                        
                                        <button type="button" class="btn btn-light rightanglebutton ms-3" onclick="switchCategory(1)"><i class="fa fa-angle-right"></i></button>
                                    </div>
                                    <div class="swiper mySwiper">
                                        <div class="swiper-wrapper">
                                            @foreach ($charmcategory as $index => $cac)
                                                @php
                                                $alphaproduct= DB::table('tbl_charm_necklace_product')
                                                            ->where('charm_category_id', $cac->id)
                                                            ->where('qty','>', 0)
                                                            ->get();
                                                @endphp

                                                <div class="swiper-slide">
                                                    <div class="alphabet-grid ">
                                                        @foreach ($alphaproduct as $alphapro)
                                                            <img src="{{ asset('storage/app/public/uploads/charms') }}/{{ $alphapro->image }}"
                                                                class="clickable-charm m-2" 
                                                                data-type="charms" data-id="{{ $alphapro->id }}" />
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                
                            
                            </div>


                        </div>
                        <div id="chain" class="tab-pane fade">
                            <h3 class="fa-1x text-center mb-3">Pick a Chain</h3>
                            <div class="chain-grid">
                                @foreach ($chainthumbnail as $chain)
                                
                                <img src="{{ asset('storage/app/public/uploads/charms') }}/{{$chain->chain_circle_image}}" alt="A"
                                class="clickable-chain" data-type="chain" data-id="{{$chain->id}}" data-src="{{ asset('storage/app/public/uploads/charms') }}/{{$chain->chain_png}}">
                                
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        @if(!empty($cartdata))
                            <button type="button" id="checkcharmval" class="cradial1buttonmain" >Update to Cart</button>
                        @else
                            <button type="button" id="checkcharmval" class="cradial1buttonmain" >Add to Cart</button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 
            <div class="text-center mt-3 mb-3">
                <img class="head-design" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                <h2 class="mb-3">DESIGN IDEAS</h2>

                <div class="container">
                    <div class="related-product owl-carousel owl-theme">
                        <div class="item">
                            <div class="chain-design-image">
                                <img src="{{ asset('userassets/images/product/charm-bracelet.png') }}"
                                    alt="Travel-Friendly Jewelry Box">
                            </div>
                            <div class="product-details">
                            </div>
                        </div>
                        <div class="item">
                            <div class="chain-design-image">
                                <img src="{{ asset('userassets/images/product/charm-bracelet.png') }}"
                                    alt="Travel-Friendly Jewelry Box">
                            </div>
                            <div class="product-details">
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->


        </div>

        <div class="container mt-5">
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
                    <div id="product-detailcollapseOne" class="accordion-collapse collapse" aria-labelledby="product-detail"
                        data-bs-parent="#accordionFlushExample">
                      

                       
                        @if($no_of_charms==1)
                            <img src="{{ asset('userassets/images/charmneck/3-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==2)
                            <img src="{{ asset('userassets/images/charmneck/3-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==3)
                            <img src="{{ asset('userassets/images/charmneck/3-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==4)
                            <img src="{{ asset('userassets/images/charmneck/4-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==5)
                            <img src="{{ asset('userassets/images/charmneck/5-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==6)
                            <img src="{{ asset('userassets/images/charmneck/6-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==7)
                            <img src="{{ asset('userassets/images/charmneck/7-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==8)
                            <img src="{{ asset('userassets/images/charmneck/8-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==9)
                            <img src="{{ asset('userassets/images/charmneck/9-Charm-Necklace-Description.jpg') }}" class="img-fluid" >
                        @endif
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
                        <p>Delivered within 3 days to 7 days after placing your order.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



   
</form>


@endsection




@section('customscript')

<!-- Include Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<script>
    const charmCategories = @json($charmcategory);
    let currentIndex = 0;

    const categoryName = document.getElementById('categoryName');

    const swiper = new Swiper('.mySwiper', {
        slidesPerView: 1,
           centeredSlides: true,
    spaceBetween: 10,
        allowTouchMove: true,
        on: {
            slideChange: () => {
                currentIndex = swiper.activeIndex;
                updateCategoryName();
            }
        }
    });

    function updateCategoryName() {
        categoryName.innerText = charmCategories[currentIndex]?.category_name || '';
    }

    function switchCategory(direction) {
        let newIndex = currentIndex + direction;
        if (newIndex >= 0 && newIndex < charmCategories.length) {
            swiper.slideTo(newIndex);
            currentIndex = newIndex;
            updateCategoryName();
        }
    }
</script>

<script>
  
    $('#checkcharmval').click(function () {
    var allFieldsFilled = true;

    $('.charm-slot').each(function () {
        var charmId = $(this).find('input[name="charm_id[]"]').val()?.trim();
        var charmType = $(this).find('input[name="charm_type[]"]').val()?.trim();

        // Remove old error styles
        /* $(this).removeClass('border border-danger'); */

        if (!charmId || !charmType) {
            allFieldsFilled = false;

            // Highlight the incomplete charm slot
            /* $(this).addClass('border border-danger'); */
        }
    });

    if (!allFieldsFilled) {
        Swal.fire({
            icon: 'error',
            title: 'All charm slots must be completely filled.',
            showConfirmButton: false,
            timer: 3000
        });
    } else {
        $('#charmnecklaceform').submit();
    }
});


document.addEventListener("DOMContentLoaded", function () {
    let lastTappedSlot = null;
    let selectedCharmSrc = null;
    let iddata = null;
    let data_type = null;

    autoSelectFirstCharm();

    document.addEventListener("click", function (event) {
        const target = event.target;

        // 🟡 Tap on a slot (empty or filled)
        if (target.classList.contains("charm-slot")) {
            if (lastTappedSlot && lastTappedSlot !== target) {
                lastTappedSlot.classList.remove("tapped");
            }

            lastTappedSlot = target;
            lastTappedSlot.classList.add("tapped");
            return;
        }

        

        // 🟢 Click on a charm to place/replace in tapped slot
        if (target.classList.contains("clickable-charm")) {
            if (!lastTappedSlot) return;

            selectedCharmSrc = target.getAttribute("src") || target.getAttribute("data-src");
            iddata = target.getAttribute("data-id");
            data_type = target.getAttribute("data-type");

            lastTappedSlot.innerHTML = `
                <div class="charm-slot-content">
                <img src="${selectedCharmSrc}" class="placed-charm">
                <input type="hidden" name="charm_id[]" value="${iddata}">
                <input type="hidden" name="charm_type[]" value="${data_type}">
                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                </div>
            `;
            lastTappedSlot.classList.add("filled");

            // Do NOT reset tapped slot — keep it active for further charm clicks
            return;
        }

        // 🔴 Remove charm
        if (target.classList.contains("removecharm") || target.closest(".removecharm")) {
            const slot = target.closest(".charm-slot");
            if (slot) {
                slot.innerHTML = "";
                slot.classList.remove("filled");

                // Keep it tapped if this is the active one
                if (slot !== lastTappedSlot) {
                    slot.classList.remove("tapped");
                } else {
                    // Optional: keep it active or clear if you want
                    lastTappedSlot = slot;
                }
            }
        }
    });

    // 🧩 Chain charm selection logic
    document.addEventListener("click", function (event) {
        const target = event.target;

        if (target.classList.contains("clickable-chain")) {
            selectedCharmSrc = target.getAttribute("data-src");
            iddata = target.getAttribute("data-id");
            data_type = target.getAttribute("data-type");

            clearAllChainSlots();
            placeCharmInSlot(selectedCharmSrc, iddata, data_type);
        }
    });

    function autoSelectFirstCharm() {
        const firstCharm = document.querySelector(".clickable-chain");
        if (firstCharm) {
            selectedCharmSrc = firstCharm.getAttribute("data-src");
            iddata = firstCharm.getAttribute("data-id");
            data_type = firstCharm.getAttribute("data-type");

            clearAllChainSlots();
            placeCharmInSlot(selectedCharmSrc, iddata, data_type);
        }
    }

    function clearAllChainSlots() {
        document.querySelectorAll(".chain-slot").forEach(slot => {
            slot.innerHTML = "";
        });
    }

    function placeCharmInSlot(src, id, type) {
        const emptySlot = document.querySelector(".chain-slot:not(:has(img))");
        if (emptySlot) {
            emptySlot.innerHTML = `
                
                <img src="${src}" class="necklace-img">
                <input type="hidden" name="charm_id[]" value="${id}">
                <input type="hidden" name="charm_type[]" value="${type}">
            `;
        }
    }
});








</script>
@endsection