@extends('master')
@section('title', 'Beaded Bracelet Page')



@section('customstyle')
<!-- Include Swiper styles -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

@endsection

@section('content')

<form action="{{ route('addtocart') }}" method="POST" id="beadedform">
@csrf
    <section class="category-section">
        <div class="container">
            <div class="charm-section-heading text-center mt-3 mb-3">
                <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                <h2>{{$product->title}}</h2>
                <p class="mb-0">Rs. {{$product->price}} </p>
                <img class="img-2" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt=""
                    style="transform: scaleY(-1);">
            </div>

            <input type="hidden" name="product_id" value="{{$product->id}}" >
            <input type="hidden" name="charm_type[]" value="beaded" >
            <input type="hidden" name="product_type" value="8" >
            
            @if(!empty($cartdata))
            <input type="hidden" name="cart_id" value="{{$cartdata->id}}" >
            <input type="hidden" name="bead_size" value="{{$cartdata->bead_size}}" >
            @else
            <input type="hidden" name="bead_size" value="{{$bead_size}}" >

            @endif

            <div class="product-about row">
                <div class="col-sm-12 col-lg-5 col-12 ">
            @php 
                
                // $images=$images[0];
                if(!empty($product->customize_bracelet)){
                    
                    $images=$product->customize_bracelet;
                
                    
                }else{
                    $images="";
                }

                if(!empty($cartdata)){

                $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array

               
                $bead_size = array_filter($productdescription, function ($charm) {
                    return $charm['charm_type'] === 'beaded';
                });
                $bead_size = reset($bead_size); 
               
                $beadedCharm = array_filter($productdescription, function ($charm) {
                    return $charm['charm_type'] === 'charms';
                });
                $beadedCharm = reset($beadedCharm); 

                $beadedCharm = DB::table('tbl_beaded_product')->where('id', $beadedCharm['charm_id'])->first();

            }
            @endphp

            @if(!empty($cartdata))
            
            
            <input type="hidden" name="charm_id[]" value="{{$bead_size['charm_id']}}" >
            @else
            <input type="hidden" name="charm_id[]" value="{{$bead_size}}" >

            @endif
                    <div class="beadedbraceletcustomise">
                        <img class="beadedbracelet-img" src="{{ asset('storage/app/public/uploads/products/' . $images) }}"
                            alt="chain">
                            
                        @if(!empty($cartdata))
                        
                        @php 
                        
                        
                             $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array
                            
                               $chainCharm = array_filter($productdescription, function ($charm) {
                                    return $charm['charm_type'] === 'charms';
                                });
                            
                                
                                $chainCharm = reset($chainCharm);
    
    
                        
                        @endphp
                            
                            <div class="charmbeadedbracelet beadedbracelet-place charm-slot filled">
                                <input type="hidden" name="charm_id[]" value="{{$chainCharm['charm_id']}}">
                                <input type="hidden" name="charm_type[]" value="charms" >
                                <img class="placed-charm" src="{{ asset('storage/app/public/uploads/charms/' . $beadedCharm->image) }}"
                                alt="chain">
                                <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                            </div>
                        @else
                        <div class="charmbeadedbracelet beadedbracelet-place charm-slot">
                            <input type="hidden" name="charm_id[]" >
                            <input type="hidden" name="charm_type[]" >
                        </div>
                        @endif

                    </div>
                </div>

                <div class="col-sm-12 col-lg-7 col-12 ">
                    <ul class="nav nav-tabs justify-content-space-evenly charmnecklacetab" id="charmTabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#charms">Charms</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#Alphabets">Alphabets</a>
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
                                                    $alphaproduct = DB::table('tbl_beaded_product')
                                                        ->where('charm_type', 1)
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
                        <div id="Alphabets" class="tab-pane fade">
                        <div class="charms-grid">
                            
                        
                          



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
                                            $alphaproduct= DB::table('tbl_beaded_product')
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
                        </div>
                    </div>

                    <div class="mt-3">
                    @if(!empty($cartdata))
                        <button type="button" id="submitBtn" class="cradial1buttonmain">Update to
                            Cart</button>
                            @else
                            <button type="button" id="submitBtn" class="cradial1buttonmain" >Add to
                                Cart</button>

                            @endif
                    </div>
                </div>
            </div>



        </div>

        <!-- <div class="container mt-5">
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
                        <div class="accordion-body">
                            <p>This elegant beaded bracelet features carefully selected beads,
                                strung together with precision for a chic and timeless look. With
                                a comfortable, elastic design, it's perfect for daily wear or special
                                occasions. Made from high-quality materials like glass, stone, or
                                wood, this versatile bracelet adds a touch of bohemian charm to
                                any outfit. Ideal for layering or wearing alone, it's a must-have
                                accessory for any jewelry collection.</p>

                        </div>
                        <div class="d-flex productdetailaccordian">
                            <p>COLOUR :<span>Blue</span></p>
                            <p>MATERIAL : <span>Glass Beads</span></p>
                            <p>CHAIN LENGTH :<span>21 cm</span></p>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header productdetailsdropdown" id="flush-headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#product-detailcollapseTwo" aria-expanded="false"
                            aria-controls="product-detailcollapseTwo">
                            <span><img src="{{ asset('userassets/images/icon/customize.png') }}"></span>
                            How To Customize
                        </button>
                    </h2>
                    <div id="product-detailcollapseTwo" class="accordion-collapse collapse"
                        aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">
                            ...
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
                            ...
                        </div>
                    </div>
                </div>

            </div>
        </div> -->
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
    const alphaCategories = @json($charmaplhacategory);
    let currentAlphaIndex = 0;

    const alphaCategoryName = document.getElementById('alphaCategoryName');

    const alphaSwiper = new Swiper('.alphaSwiper', {
        slidesPerView: 1,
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


    
$('#submitBtn').click(function () {
    
    var hasCharmSelected = false;

    $('.charm-slot').each(function () {
        var charmId = $(this).find('input[name="charm_id[]"]').val()?.trim();
        var charmType = $(this).find('input[name="charm_type[]"]').val()?.trim();

        // Remove old error styles
        /* $(this).removeClass('border border-danger'); */

        if (charmId && charmType) {
            hasCharmSelected = true;
        }
    });

    if (!hasCharmSelected) {
        // Highlight empty charm-slot boxes
        $('.charm-slot').each(function () {
            var charmId = $(this).find('input[name="charm_id[]"]').val()?.trim();
            var charmType = $(this).find('input[name="charm_type[]"]').val()?.trim();

            if (!charmId || !charmType) {
                /* $(this).addClass('border border-danger'); */
            }
        });

        Swal.fire({
            icon: 'error',
            title: 'Please select charms.',
            showConfirmButton: false,
            timer: 3000
        });
    } else {
         $('#beadedform').submit();
    }
    });
</script>





<!-- Initialize Swiper -->
<script>
    const swiper = new Swiper('.mySwiper', {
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