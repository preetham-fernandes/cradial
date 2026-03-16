@extends('master')
@section('title', 'product discription final')

@section('content')


<section class="product-section">
    <div class="container">
        <div class="product-about row">
            <div class="col-sm-12 col-lg-5 col-12 product-image">
                <img src="{{ asset('userassets/images/product/beaded-braslet.png') }}" alt="Black Handbag Necklace">
            </div>
            <div class="col-sm-12 col-lg-7 col-12 product-details">
                <h1>Good Looking</h1>
                <p>Beaded braslet</p>
                <p class="price">Rs. 99 <span class="original-price">Rs. 199</span></p>
                <p class="availability">In Stock</p>

                <!-- <div class="color-options">
                    <label>Colours:</label>
                    <div class="colors">
                        <span style="background: #f3a5a5;"></span>
                        <span style="background: #ffffff;"></span>
                        <span style="background: #d4f1f9;"></span>
                    </div>
                </div> -->

                <hr>
                <div class="alphabet-options">
                    <h6>Number Of Beads</h6>
                    <div class="number-beads">
                        <div>
                            <button>19 </button>
                            <p>(7 to 14 years of age)</p>
                        </div>
                        <div>
                            <button>20</button>
                            <p>(For small wrist)</p>
                        </div>
                        <div>
                            <button>21</button>
                            <p>(Most Prefered size)</p>
                        </div>
                        <div>
                            <button>22</button>
                            <p>(One over regular)</p>
                        </div>
                        <div>
                            <button>23</button>
                            <p>(Healthy Wrists)</p>
                        </div>
                        <div>
                            <button>24</button>
                            <p>(very healthy wrists)</p>
                        </div>

                    </div>

                    <button class="customisebutton">Customise(Add A Charm To Your braslet)</button>
                </div>

                <div class="quantity-control mt-4 mb-4">
                    <button class="plusminus" id="decrease">-</button>
                    <input type="number" id="quantity" value="1" min="1">
                    <button class="plusminus" id="increase">+</button>
                    <button class="cradial1buttonmain" data-bs-toggle="modal" data-bs-target="#upgradeModal">Add to Cart</button>

                    <button class="cradial1buttonmain">Add to Whishlist</button>
                </div>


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
        </div>

        <hr>

        <div class="additional-info">
            <h2>Bought Together</h2>
            <div class="container">
                <div class="related-product owl-carousel owl-theme">
                    <div class="item">
                        <div class="product-image">
                            <img src="{{ asset('userassets/images/Bracelet-18K-Yellow-Gold-Vermeil-00.jpg') }}"
                                alt="Travel-Friendly Jewelry Box">
                        </div>
                        <div class="product-details">
                            <h1>Travel-Friendly </h1>
                            <span>Jewelry Box</span>
                            <p class="price">Rs. 350 <span class="original-price">Rs. 600</span></p>
                        </div>
                    </div>
                    <div class="item">
                        <div class="product-image">
                            <img src="{{ asset('userassets/images/Bracelet-18K-Yellow-Gold-Vermeil-00.jpg') }}"
                                alt="Travel-Friendly Jewelry Box">
                        </div>
                        <div class="product-details">
                            <h1>Travel-Friendly</h1>
                            <span>Jewelry Box</span>
                            <p class="price">Rs. 350 <span class="original-price">Rs. 600</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection