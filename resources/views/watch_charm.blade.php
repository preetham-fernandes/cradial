@extends('master')
@section('title', 'Watch Charm')

@section('content')

<form action="{{ route('addtocart') }}" method="POST">
@csrf

    <section class="category-section">
        <div class="container">
            <div class="charm-section-heading text-center mt-3 mb-3">
                <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                <h2>Watch Charm</h2>
                <p class="mb-0">Rs. {{ $price }}</p>
                <img class="img-2" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt=""
                    style="transform: scaleY(-1);">
            </div>
            <input type="hidden" name="product_type" value="6">
            <input type="hidden" name="price" value="{{$price}}">
            <div class="product-about row">
                <div class="col-sm-12 col-lg-6 col-12 ">
                    <div class="phonecharmcustomise">
                    <div class="chain-slot"></div>
                        
                        <div class="phonecharm-place charm-slot">
                            <p class="addcharmtext charm-slot "> Tap here to add charm </p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-lg-6 col-12 product-details">


                    <div class="color-options">
                        <label>Colours:</label>
                        
                        <div class="colors">
                            @if($phonethread->count() > 0)
                                @foreach ($phonethread as $pt)
                                    <span style="background: {{$pt->color_code}};" title="{{$pt->name}}" 
                                    class="clickable-chain" data-type="phonethread" data-id="{{$pt->id}}" data-src="{{ asset('storage/app/public/uploads/charms') }}/{{$pt->image}}" 
                                    ></span>
                                @endforeach
                            @endif
                            
                        </div>
                    </div>

                    <ul class="nav nav-tabs justify-content-space-evenly hqcharmtab" id="charmTabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#charms">Charms</a>
                        </li>

                        <li class="nav-item ">
                            <a class="nav-link" data-bs-toggle="tab" href="#alphabets">Alphabet</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div id="charms" class="tab-pane fade">
                        <div class="charms-grid">
                            <ul class="nav nav-pills mb-3 alphacategory" id="pills-tab" role="tablist">

                                @foreach ($charmcategory as $index => $cc)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $index == 0 ? 'active' : '' }}" 
                                            id="pills-{{$cc->category_name}}-tab" 
                                            data-bs-toggle="pill" 
                                            data-bs-target="#pills-{{$cc->id}}" 
                                            type="button" 
                                            role="tab" 
                                            aria-controls="pills-{{$cc->id}}" 
                                            aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                                            {{$cc->category_name}}
                                        </button>
                                    </li>
                                @endforeach


                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                @foreach ($charmcategory as $index => $cac)

                                    @php
                                        $alphaproduct= DB::table('tbl_watch_product')
                                            ->where('charm_type', 1)
                                            ->where('charm_category_id', $cac->id)
                                            ->where('qty','>', 5)
                                            ->get();
                                    @endphp

                                    <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" 
                                        id="pills-{{$cac->id}}" 
                                        role="tabpanel" 
                                        aria-labelledby="pills-{{$cac->id}}-tab">
                                        
                                        <h3 class="fa-1x text-center mb-3">{{$cac->category_name}}</h3>

                                        <div class="alphabet-grid">
                                            @foreach ($alphaproduct as $alphapro)
                                                
                                                <img src="{{ asset('storage/app/public/uploads/charms') }}/{{$alphapro->image}}" alt="A"
                                                class="clickable-charm" data-type="charms" data-id="{{$alphapro->id}}" data-src="{{ asset('storage/app/public/uploads/charms') }}/{{$alphapro->image}}" >
                                            @endforeach
                                        </div>

                                    </div>
                                @endforeach
                            
                            </div>
                        </div>
                        </div>


                        <div id="alphabets" class="tab-pane fade alphabets fade show active">

                        <div class="charms-grid">
                            <ul class="nav nav-pills mb-3 alphacategory" id="pills-tab" role="tablist">

                                @foreach ($charmaplhacategory as $index => $cc)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $index == 0 ? 'active' : '' }}" 
                                            id="pills-{{$cc->category_name}}-tab" 
                                            data-bs-toggle="pill" 
                                            data-bs-target="#pills-{{$cc->id}}" 
                                            type="button" 
                                            role="tab" 
                                            aria-controls="pills-{{$cc->id}}" 
                                            aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                                            {{$cc->category_name}}
                                        </button>
                                    </li>
                                @endforeach


                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                @foreach ($charmaplhacategory as $index => $cac)

                                    @php
                                        $alphaproduct= DB::table('tbl_watch_product')
                                            ->where('charm_type', 2)
                                            ->where('charm_category_id', $cac->id)
                                            ->where('qty','>', 5)
                                            ->get();
                                    @endphp

                                    <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" 
                                        id="pills-{{$cac->id}}" 
                                        role="tabpanel" 
                                        aria-labelledby="pills-{{$cac->id}}-tab">
                                        
                                        <h3 class="fa-1x text-center mb-3">{{$cac->category_name}}</h3>

                                        <div class="alphabet-grid">
                                            @foreach ($alphaproduct as $alphapro)
                                                
                                                <img src="{{ asset('storage/app/public/uploads/charms') }}/{{$alphapro->image}}" alt="A"
                                                class="clickable-charm" data-type="charms" data-id="{{$alphapro->id}}" data-src="{{ asset('storage/app/public/uploads/charms') }}/{{$alphapro->image}}" >
                                            @endforeach
                                        </div>

                                    </div>
                                @endforeach
                            
                            </div>
                        </div>

                        


                                

                            
                        </div>



                    </div>

                    <div class="mt-3">
                        <button type="button" class="cradial1buttonmain" data-bs-toggle="modal" data-bs-target="#ageHandModal">Add to
                            Cart</button>
                    </div>
                </div>

                <div class="accordion accordion-flush mt-3" id="accordionFlushExample">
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
            </div>


            <!--      <div class="text-center mt-3 mb-3">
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

                                <p class="price">Rs. 350 <span class="original-price">Rs. 600</span></p> 
                            </div>
                        </div>
                    </div>
                </div> 



            </div>-->


        </div>


    </section>



    <div class="modal fade" id="ageHandModal" tabindex="-1" aria-labelledby="ageHandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ageHandModalLabel">Choose Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
           <div class="modal-body ageHandlist">
            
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

            <div class="modal-footer">
                <button type="submit" class="btn btn-success cradial1buttonmain">Add to Cart</button>
            </div>
        </div>
    </div>
</div>
</form>

@endsection



@section('customscript')

<script>
  document.addEventListener("DOMContentLoaded", function () {
    let selectedCharmSrc = null;

    autoSelectFirstCharm();

    // Event Delegation for dynamically loaded elements
    document.addEventListener("click", function (event) {
        // Click on charm to select it
        if (event.target.classList.contains("clickable-charm")) {
            selectedCharmSrc = event.target.getAttribute("data-src"); // Store selected charm image
            iddata = event.target.getAttribute("data-id"); // Store selected charm image
            data_type = event.target.getAttribute("data-type"); // Store selected charm image
            console.log("Selected Charm:", iddata);
            
        }

        // Click on charm slot to place the selected charm
        if (event.target.classList.contains("charm-slot")) {
            if (selectedCharmSrc) {
                event.target.innerHTML = `
                    <img src="${selectedCharmSrc}" class="placed-charm">
                    <input type="hidden" name="charm_id[]" value="${iddata}">
                    <input type="hidden" name="charm_type[]" value="${data_type}">
                    <button type="button" class="removecharm"><i class="fa fa-close"></i></button>
                `;
            }
        }

         // Click on remove button or the <i> icon inside it
         if (event.target.classList.contains("removecharm") || event.target.closest(".removecharm")) {
            let slot = event.target.closest(".charm-slot");
            if (slot) {
                slot.innerHTML = ""; // Remove charm and button
            }
        }
        
    });
    
    document.addEventListener("click", function (event) {
    let selectedCharmSrc = null;
    let iddata = null;
    let data_type = null;

    // Click on a charm to select it
    if (event.target.classList.contains("clickable-chain")) {
        selectedCharmSrc = event.target.getAttribute("data-src"); // Store selected charm image
        iddata = event.target.getAttribute("data-id");
        data_type = event.target.getAttribute("data-type");

        // console.log("Selected Charm:", selectedCharmSrc, "ID:", iddata, "Type:", data_type);

        clearAllChainSlots();
        // Place charm directly into the first empty chain slot
        placeCharmInSlot(selectedCharmSrc, iddata, data_type);
    }
});

function autoSelectFirstCharm() {
        let firstCharm = document.querySelector(".clickable-chain");
        if (firstCharm) {
            selectedCharmSrc = firstCharm.getAttribute("data-src");
            iddata = firstCharm.getAttribute("data-id");
            data_type = firstCharm.getAttribute("data-type");

            // Place the first charm by default
            clearAllChainSlots();
            placeCharmInSlot(selectedCharmSrc, iddata, data_type);
        }
    }

function clearAllChainSlots() {
    document.querySelectorAll(".chain-slot").forEach(slot => {
        slot.innerHTML = ""; // Empty all slots
    });
}


// Function to place charm in the first available .chain-slot
function placeCharmInSlot(selectedCharmSrc, iddata, data_type) {
    if (!selectedCharmSrc || !iddata || !data_type) {
        // console.log("No charm selected!");
        return;
    }

    // Find the first empty .chain-slot
    let emptySlot = document.querySelector(".chain-slot:not(:has(img))");

    if (emptySlot) {
        emptySlot.innerHTML = `
            <img src="${selectedCharmSrc}" class="thread-img">
            <input type="hidden" name="charm_id[]" value="${iddata}">
            <input type="hidden" name="charm_type[]" value="${data_type}">
            
        `;

        // attachRemoveEvent(emptySlot); // Attach remove event to the new button
    } else {
        // console.log("No empty slot available!");
    }
}

    
});




</script>
@endsection