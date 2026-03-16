@extends('master')
@section('title', 'Charm bracelate')

@section('content')

    <section class="category-section">
        <div class="container">
            <div class="charm-section-heading text-center mt-3 mb-3">
                <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                <h2>5 Charm Bracelet</h2>
                <p class="mb-0">Rs. 300

                </p>
                <img class="img-2" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt=""
                    style="transform: scaleY(-1);">
            </div>
            <div class="product-about row mb-5">
                <div class="col-sm-12 col-lg-5 col-12">
                    <div class="charmcustomise">
                        <img class="chain-img" src="{{ asset('userassets/images/customecategory/chain.png') }}" alt="chain">
                        <ul class="charm-place">
                            <li>
                                <div></div>
                            </li>
                            <li>
                                <div></div>
                            </li>
                            <li>
                                <div></div>
                            </li>
                            <li>
                                <div></div>
                            </li>
                            <li>
                                <div></div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-sm-12 col-lg-7 col-12 product-details">
                    <ul class="nav nav-tabs justify-content-space-evenly charmtab" id="charmTabs">
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#charms">Charms</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#alphabets">Alphabets</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#chain">Chain</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div id="charms" class="tab-pane fade">
                            <h3 class="fa-1x text-center mb-3">Charms Section</h3>
                            <div class="necklace-grid">
                                <!-- <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="A"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="B"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="C"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="D"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="E"
                                    draggable="true"> -->
                            </div>
                        </div>
                        <div id="alphabets" class="tab-pane alphabets fade show active">
                            <h3 class="fa-1x text-center mb-3">White Alphabets</h3>
                            <div class="alphabet-grid">
                                <img src="{{ asset('userassets/images/charm-alphabets/A.png') }}" alt="A" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/B.png') }}" alt="B" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/C.png') }}" alt="C" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/D.png') }}" alt="D" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/E.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/F.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/G.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/H.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/I.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/J.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/K.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/L.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/M.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/N.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/O.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/P.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/Q.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/R.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/S.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/T.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/U.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/V.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/W.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/X.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/Y.png') }}" alt="E" draggable="true">
                                <img src="{{ asset('userassets/images/charm-alphabets/Z.png') }}" alt="E" draggable="true">
                            </div>
                        </div>
                        <div id="chain" class="tab-pane fade">
                            <h3 class="fa-1x text-center mb-3">Pick a Chain</h3>
                            <div class="chain-grid">
                                <img src="{{ asset('userassets/images/customecategory/chainselect.png') }}" alt="A"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/customecategory/chainselect.png') }}" alt="B"
                                    draggable="true">
                                <img src="{{ asset('userassets/images/customecategory/chainselect.png') }}" alt="C"
                                    draggable="true">
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button class="cradial1buttonmain" data-bs-toggle="modal" data-bs-target="#ageHandModal">Add to
                            Cart</button>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5 mb-3">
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
                                <!-- <h1>Travel-Friendly </h1> -->
                                <!-- <span>Jewelry Box</span>
                                <p class="price">Rs. 350 <span class="original-price">Rs. 600</span></p> -->
                            </div>
                        </div>
                        <div class="item">
                            <div class="chain-design-image">
                                <img src="{{ asset('userassets/images/product/charm-bracelet.png') }}"
                                    alt="Travel-Friendly Jewelry Box">
                            </div>
                            <div class="product-details">
                                <!-- <h1>Travel-Friendly</h1> -->
                                <!-- <span>Jewelry Box</span>
                                <p class="price">Rs. 350 <span class="original-price">Rs. 600</span></p> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    </section>


    <script>

    </script>

@endsection