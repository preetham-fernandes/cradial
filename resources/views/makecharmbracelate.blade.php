@extends('master')
@section('title', 'Make Charm bracelet')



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
    $braceletcartchain = DB::table('tbl_charm_bracelet_chain')->where('id', $chainCharm['charm_id'])->first();





}


@endphp


@section('customstyle')
<!-- Include Swiper styles -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<style>
/* .swiper-slide {*/
/*    width: auto !important;*/
/*    display: flex !important;*/
/*    justify-content: center;*/
/*}*/

    

    .charm-place li div img {
        position: static !important;

        object-fit: contain; /* Ensures the image fits without cropping */
        display: block;
        margin: auto; /* Centers the image */
    }


    @media only screen and (max-width: 580px) {

        @php 

        if($no_of_charms==6){
        @endphp
        .charm-place li div {
            height: 70px;
            width: 49px;
            text-align: center;
            border: 3px dotted #b2ab7a6b;
            cursor: pointer;
        }

        .charm-place li div::before {
            content: "Tap\A to \A add";
            position: absolute;
            font-size: 11px;
            top: 13px;
            left: 0;
            right: 0;
            bottom: 0;
            white-space: pre-line;
            z-index: -1;
            color: #d0d0d0;
        }

        @php
    }
    @endphp

    @php 

if($no_of_charms==7){
@endphp
.charm-place li div {
    height: 62px;
    width: 40px;

    text-align: center;
    border: 3px dotted #b2ab7a6b;
    cursor: pointer;
}

.charm-place li div::before {
    content: "Tap\A to \A add";
    position: absolute;
    font-size: 9px;
    top: 13px;
    left: 0;
    right: 0;
    bottom: 0;
    white-space: pre-line;
    z-index: -1;
    color: #d0d0d0;
}

@php
}
@endphp


@php 

if($no_of_charms==8){
@endphp
.charm-place li div {
    height: 50px;
    width: 34px;
        text-align: center;
        border: 3px dotted #b2ab7a6b;
        cursor: pointer;
}

.charm-place li div::before {
    content: "Tap\A to \A add";
    position: absolute;
    font-size: 7px;
    top: 13px;
    left: 0;
    right: 0;
    bottom: 0;
    white-space: pre-line;
    z-index: -1;
    color: #d0d0d0;
}

@php
} 
@endphp

@php 

if($no_of_charms==9){
@endphp
.charm-place li div {
    height: 55px;
    width: 30px;
        text-align: center;
        border: 3px dotted #b2ab7a6b;
        cursor: pointer;
}

.charm-place li div::before {
    content: "Tap\A to \A add";
    position: absolute;
    font-size: 7px;
    top: 13px;
    left: 0;
    right: 0;
    bottom: 0;
    white-space: pre-line;
    z-index: -1;
    color: #d0d0d0;
}

@php
}
@endphp
    }



 
</style>    
@endsection

@section('content')
<form action="{{ route('addtocart') }}" method="POST">
@csrf
    <section class="category-section">
        <div class="container">

        


            <div class="charm-section-heading text-center mt-3 mb-3">
                <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                <h2>{{$no_of_charms}} Charm Bracelet</h2>
                <p class="mb-0">Rs. {{$price}}

                </p>
                <img src="{{ asset('userassets/images/charmfooter.png') }}" alt="">
            </div>

          
    
                <input type="hidden" name="product_type" value="2">
                <input type="hidden" name="quantity" value="1">

                @if(!empty($cartdata))
                    <input type="hidden" name="no_of_charms" value="{{$nonChainCount}}">
                    <input type="hidden" name="cart_id" value="{{$cartdata->id}}" >
                @else
                    <input type="hidden" name="no_of_charms" value="{{$no_of_charms}}">
                @endif
            
            <div class="product-about row mb-5">
                <div class="col-sm-12 col-lg-6 col-12">
                    <div class="charmcustomise">
                        <div class="chain-img1"></div>
                        <!-- <img class="chain-img" src="{{ asset('userassets/images/customecategory/chain.png') }}" alt="chain"> -->
                        <div class="chain-slot">
                            @if(!empty($cartdata))
                            
                                <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletcartchain->chain_png) }}" class="chain-img ">
                                <input type="hidden" name="charm_id[]" value="{{$chainCharm['charm_id']}}">
                                <input type="hidden" name="charm_type[]" value="chain">

                            @endif
                        </div>
                        <ul class="charm-place">

                            @php
                            if(!empty($cartdata)){
                            foreach($productdescription as $pro){

            
                                if($pro['charm_type']=='alphabet'){
                                    $braceletproduct=DB::table('tbl_charm_bracelet_product')->where('charm_type',2)->where('id', $pro['charm_id'])->first();
                                }else{
                                    $braceletproduct=DB::table('tbl_charm_bracelet_product')->where('charm_type',1)->where('id',  $pro['charm_id'])->first();

                                }

                                if($pro['charm_type']!='chain'){
                            
                            @endphp


                           

                             <li>
                                <div class="charm-slot charm-slot tapped filled" data-index="0">
                                    
                                    <img src="{{ asset('storage/app/public/uploads/charms/' . $braceletproduct->image) }}" class="placed-charm">
                                    <input type="hidden" name="charm_id[]" value="{{$pro['charm_id']}}">
                                    <input type="hidden" name="charm_type[]" value="{{$pro['charm_type']}}">
                                    <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                                </div>
                            </li>
                               
                            @php

                                }
                                    

                            }

                            }else{
                            @endphp



                            @for ($i = 0; $i < $no_of_charms; $i++)
                                <li>
                                    <div class="charm-slot"  data-index="{{ $i }}">
                                        
                                        <input type="hidden" name="charm_id[]" value="">
                                        <input type="hidden" name="charm_type[]" value="">

                                    </div>

                                    
                                </li>
                            @endfor


                            @php
                            }
                            @endphp


                       
                           
                        </ul>
                    </div>
                </div>

                <div class="col-sm-12 col-lg-6 col-12 product-details normalcharms">
                    <ul class="nav nav-tabs justify-content-space-evenly charmtab" id="charmTabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#charms">Charms</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " data-bs-toggle="tab" href="#alphabets">Alphabets</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#chain">Chain</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div id="charms" class="tab-pane fade show active">
                            <!-- <h3 class="fa-1x text-center mb-3">Charms Section</h3> -->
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
                                                    $alphaproduct = DB::table('tbl_charm_bracelet_product')
                                                        ->where('charm_type', 1)
                                                        ->where('charm_category_id', $cac->id)
                                                        ->where('qty', '>', 0)
                                                        ->get();
                                                @endphp

                                                <div class="swiper-slide">
                                                    <div class="alphabet-grid">
                                                        @foreach ($alphaproduct as $alphapro)
                                                            <img src="{{ asset('storage/app/public/uploads/charms') }}/{{ $alphapro->image }}" 
                                                            class="clickable-charm m-2" data-type="charms" data-id="{{ $alphapro->id }}" />
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                
                            
                            </div>
                        </div>
                        <div id="alphabets" class="tab-pane alphabets fade">
                            
                            <div class="charms-grid">
                                <!-- Category Navigation -->
                                <div class="d-flex justify-content-center align-items-center mb-3">
                                    <button type="button" class="btn btn-light leftanglebutton me-3" onclick="switchAlphaCategory(-1)">
                                        <i class="fa fa-angle-left"></i>
                                    </button>
                            
                                    <h5 id="alphaCategoryName" class="mb-0">
                                        {{ $charmaplhacategory[0]->category_name }}
                                    </h5>
                            
                                    <button type="button" class="btn btn-light rightanglebutton ms-3" onclick="switchAlphaCategory(1)">
                                        <i class="fa fa-angle-right"></i>
                                    </button>
                                </div>
                            
                                <!-- Swiper Slider -->
                                <div class="swiper alphaSwiper">
                                    <div class="swiper-wrapper">
                                        @foreach ($charmaplhacategory as $index => $cac)
                                            @php
                                                $alphaproduct = DB::table('tbl_charm_bracelet_product')
                                                    ->where('charm_type', 2)
                                                    ->where('charm_category_id', $cac->id)
                                                    ->where('qty','>', 0)
                                                    ->get();
                                            @endphp
                            
                                            <div class="swiper-slide">
                                              
                                                <div class="alphabet-grid ">
                                                    @foreach ($alphaproduct as $alphapro)
                                                        <img src="{{ asset('storage/app/public/uploads/charms') }}/{{ $alphapro->image }}" 
                                                             alt="A"
                                                             class="clickable-charm m-2" 
                                                             
                                                             data-type="alphabet" 
                                                             data-id="{{ $alphapro->id }}">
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

                        <div class="swipeindicator text-center">
                            <p>swipe</p>
                        </div>
                    <!-- data-bs-toggle="modal" data-bs-target="#ageHandModal" -->
                    @if(!empty($cartdata))
                        <button type="button" class="cradial1buttonmain" id="checkcharmval" >Update to
                            Cart</button>
                            @else
                            <button type="button" class="cradial1buttonmain" id="checkcharmval" >Add to
                                Cart</button>

                    @endif
                    </div>
                </div>
            </div>
      

           
        </div>



        



        <div class="container mt-5">
            <div class="accordion accordion-flush productdetaildescription" id="accordionFlushExample">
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
                      

                        @if($no_of_charms==3)
                            <img src="{{ asset('userassets/images/charm/3-charm-bracelet-description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==4)
                            <img src="{{ asset('userassets/images/charm/4-charm-bracelet-description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==5)
                            <img src="{{ asset('userassets/images/charm/5-charm-bracelet-description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==6)
                            <img src="{{ asset('userassets/images/charm/6-charm-bracelet-description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==7)
                            <img src="{{ asset('userassets/images/charm/7-charm-bracelet-description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==8)
                            <img src="{{ asset('userassets/images/charm/8-charm-bracelet-description.jpg') }}" class="img-fluid" >
                        @endif
                        @if($no_of_charms==9)
                            <img src="{{ asset('userassets/images/charm/9-charm-bracelet-description.jpg') }}" class="img-fluid" >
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


    <div class="modal fade" id="ageHandModal" tabindex="-1" aria-labelledby="ageHandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            
            <div class="modal-body ageHandlist">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            
                <h6>Pick Age Group</h6>
                <div class="form-check">
                    <input class="btn-check" type="radio" name="agegroup" id="age1" value="3 years to 14 years">
                    <label class="btn btn-outline-primary w-100 mb-2" for="age1">3 years to 14 years</label>
                </div>
                <div class="form-check">
                    <input class="btn-check" type="radio" name="agegroup" id="age2" value="15 years to 18 year">
                    <label class="btn btn-outline-primary w-100 mb-2" for="age2">15 years to 18 years</label>
                </div>
                <div class="form-check">
                    <input class="btn-check" type="radio" name="agegroup" value="19 year or above" id="age3">
                    <label class="btn btn-outline-primary w-100 mb-3" for="age3">19 years or above</label>
                </div>

                <h6>Pick Hand Size</h6>
                <div class="form-check">
                    <input class="btn-check" type="radio" name="handSize" value="small" id="sizeSmall">
                    <label class="btn btn-outline-primary w-100 mb-2" for="sizeSmall">Small</label>
                </div>
                <div class="form-check">
                    <input class="btn-check" type="radio" name="handSize" value="medium" id="sizeMedium">
                    <label class="btn btn-outline-primary w-100 mb-2" for="sizeMedium">Medium</label>
                </div>
                <div class="form-check">
                    <input class="btn-check" type="radio" name="handSize" value="large" id="sizeLarge">
                    <label class="btn btn-outline-primary w-100 mb-3" for="sizeLarge">Large</label>
                </div>
            </div>

            <div class="modal-footer text-center d-flex justify-content-center">
            @if(!empty($cartdata))
                <button type="submit" id="submitBtn" class="btn btn-success cardialagehandbtn">Update to Cart</button>
                @else
                
                <button type="submit" id="submitBtn" class="btn btn-success cardialagehandbtn">Add to Cart</button>
                @endif
            </div>
        </div>
    </div>
</div>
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
        allowTouchMove: true,
        
        // slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 10,
    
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
    const alphaCategories = @json($charmaplhacategory);
    let currentAlphaIndex = 0;

    const alphaCategoryName = document.getElementById('alphaCategoryName');

    const alphaSwiper = new Swiper('.alphaSwiper', {
        slidesPerView: 1,
        // slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 10,
        allowTouchMove: true,
        on: {
            slideChange: () => {
                currentAlphaIndex = alphaSwiper.activeIndex;
                updateAlphaCategoryName();
            }
        }
    });

    function updateAlphaCategoryName() {
        alphaCategoryName.innerText = alphaCategories[currentAlphaIndex]?.category_name || '';
    }

    function switchAlphaCategory(direction) {
        let newIndex = currentAlphaIndex + direction;
        if (newIndex >= 0 && newIndex < alphaCategories.length) {
            alphaSwiper.slideTo(newIndex);
            currentAlphaIndex = newIndex;
            updateAlphaCategoryName();
        }
    }
</script>




<!-- Initialize Swiper -->
<script>

$('#submitBtn').click(function (e) {
        console.log('Button clicked'); // ✅ First test to check if click works

        var ageSelected = $('input[name="agegroup"]:checked').length > 0;
        var handSizeSelected = $('input[name="handSize"]:checked').length > 0;

        if (!ageSelected || !handSizeSelected) {
            e.preventDefault(); // Prevent form submission
            

            Swal.fire({
            icon: 'error',
            title: 'Please select both age group and hand size.',
            
            showConfirmButton: false,
            timer: 3000,
           
        });


        }
    });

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
        $('#ageHandModal').modal('show');
    }
});



    const swiper1 = new Swiper('.mySwiper', {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: false,
        allowTouchMove: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
</script>

<script>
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
                <img src="${selectedCharmSrc}" class="placed-charm">
                <input type="hidden" name="charm_id[]" value="${iddata}">
                <input type="hidden" name="charm_type[]" value="${data_type}">
                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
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
                <img src="${src}" class="chain-img">
                <input type="hidden" name="charm_id[]" value="${id}">
                <input type="hidden" name="charm_type[]" value="${type}">
            `;
        }
    }
});





</script>
@endsection