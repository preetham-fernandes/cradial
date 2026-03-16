@extends('master')
@section('title', 'Beaded Bracelet Page')

@section('content')

    <section class="category-section">
        <div class="container">
            <div class="charm-section-heading text-center mt-3 mb-3">
                <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="">
                <h2>Beaded Bracelet</h2>
                <p class="mb-0">Rs. 999</p>
                <img class="img-2" src="{{ asset('userassets/images/bracelet_icon.png') }}" alt=""
                    style="transform: scaleY(-1);">
            </div>
            <div class="product-about row">
                <div class="col-sm-12 col-lg-5 col-12 ">

                    <div class="beadedbraceletcustomise">
                        <img class="beadedbracelet-img" src="{{ asset('userassets/images/product/beaded-braslet.png') }}"
                            alt="chain">

                        <div class="charmbeadedbracelet beadedbracelet-place">
                            <p class="addcharmtext">Tap To Add </p>
                        </div>

                    </div>
                </div>

                <div class="col-sm-12 col-lg-7 col-12 product-details">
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
                            <h3 class="fa-1x text-center mb-3"><i class="fa-solid fa-caret-left"></i> Evil Eye <i class="fa-solid fa-caret-right"></i></h3>
                            <div>
                                <div class="beadedbracelet-grid">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm1">
                                    <img src="{{ asset('userassets/images/charm/charm2.png') }}" alt="charm2">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm3">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm4">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm5">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm6">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm7">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm8">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm9">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm10">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm11">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm12">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm13">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm14">
                                    <img src="{{ asset('userassets/images/charm/charm1.png') }}" alt="charm14">
                                </div>
                            </div>
                        </div>
                        <div id="Alphabets" class="tab-pane fade">
                            <h3 class="fa-1x text-center mb-3">Pick a Alphabets</h3>
                            <div class="chain-grid">
                                <!-- <img src="{{ asset('userassets/images/customecategory/chainselect.png') }}" alt="A">
                                <img src="{{ asset('userassets/images/customecategory/chainselect.png') }}" alt="B">
                                <img src="{{ asset('userassets/images/customecategory/chainselect.png') }}" alt="C"> -->
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button class="cradial1buttonmain" data-bs-toggle="modal" data-bs-target="#ageHandModal">Add to
                            Cart</button>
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