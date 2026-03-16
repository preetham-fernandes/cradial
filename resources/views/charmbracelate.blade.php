@extends('master')
@section('title', 'product discription final')

@section('content')


<section class="product-section">
    <div class="container">
        <div class="product-about row">
            <div class="col-sm-12 col-lg-5 col-12 product-image">
                <img src="{{ asset('userassets/images/product/charm-bracelet.png') }}" alt="Black Handbag Necklace">
            </div>
            <div class="col-sm-12 col-lg-7 col-12 product-details">
                <h1>Charmie Charms</h1>
                <p>Charm bracelet</p>
                <p class="price">Rs. 350 <span class="original-price">Rs. 800</span></p>
                <p class="availability">In Stock</p>

                <div class="color-options">
                    <label>Colours:</label>
                    <div class="colors">
                        <span style="background: #f3a5a5;"></span>
                        <span style="background: #ffffff;"></span>
                        <span style="background: #d4f1f9;"></span>
                    </div>
                </div>

                <hr>


                <div class="quantity-control mt-4 mb-4">
                    <button class="plusminus" id="decrease">-</button>
                    <input type="number" id="quantity" value="1" min="1">
                    <button class="plusminus" id="increase">+</button>
                    <button class="cradial1buttonmain" data-bs-toggle="modal" data-bs-target="#ageHandModal">Add to
                        Cart</button>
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
                            <h5>Travel-Friendly </h5>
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
                            <h5>Travel-Friendly</h5>
                            <span>Jewelry Box</span>
                            <p class="price">Rs. 350 <span class="original-price">Rs. 600</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Bootstrap Modal -->
<div class="modal fade" id="ageHandModal" tabindex="-1" aria-labelledby="ageHandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ageHandModalLabel">Choose Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body ageHandlist">
                <h6>Pick Age Group</h6>
                <button class="btn btn-outline-primary w-100 mb-2">3 years to 14 years</button>
                <button class="btn btn-outline-primary w-100 mb-2">15 years to 18 years</button>
                <button class="btn btn-outline-primary w-100 mb-3">19 years or above</button>

                <h6>Pick Hand Size</h6>
                <button class="btn btn-outline-primary w-100 mb-2">Small</button>
                <button class="btn btn-outline-primary w-100 mb-2">Medium</button>
                <button class="btn btn-outline-primary w-100 mb-3">Large</button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success cradial1buttonmain">Add to Cart</button>
            </div>
        </div>
    </div>
</div>

@endsection