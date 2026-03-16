@php

    $applycss = "";
    @endphp
@if(!empty($product_slug) && $product_slug == 1)
    @php
        $applycss = "d-none";
    @endphp
@endif

<div class="pcnavview {{ $applycss }}">


<div class="offerheading">
        <p>Free Shipping On All Orders Above Rs.699</p>
    </div>
    
<div id="darkOverlay" class="dark-overlay" style="display: none;"></div>

<div class="navbartop">
    
    <div class="d-flex justify-content-between align-items-center">
        <div class="lefticons">
            <button class="btn btn-lineicon" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                aria-controls="offcanvasExample">   
                <img src="{{ asset('userassets/images/linesicon.png') }}" />
            </button>

            @if(session()->has('user_id'))
            <a href="{{ route('profile') }}" class="btn btn-lineicon">
                <img src="{{ asset('userassets/images/profileicon.png') }}" />  
                <img src="{{ asset('userassets/images/tick.png') }}" class="tick" />  
            </a>
            @else
            <a href="{{ route('loginsignup') }}" class="btn btn-lineicon">
                <img src="{{ asset('userassets/images/profileicon.png') }}" />
            </a>
            @endif
        </div>

        <div class="logo">
           <a href="{{ route('home') }}"> <img src="{{ asset('userassets/images/cradialicon.png') }}" class="logo" /></a>
        </div>

        <div class="righticons">
            <button type="button" class="btn btn-searchicon" data-bs-toggle="collapse" data-bs-target="#searchBox"
                aria-expanded="false" aria-controls="searchBox">
                <img src="{{ asset('userassets/images/searchicon.png') }}" />
            </button>
            <a href="{{ route('cart') }}" class="btn btn-bagicon">
                <img src="{{ asset('userassets/images/bagicon.png') }}" />
                @if(getcartcount()!=0)<span>{{ getcartcount() }}</span>@endif
            </a>
        </div>

    </div>
    

    <!-- search bar -->
    <div id="searchBox" class="collapse">
        <div class="search-container position-absolute w-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 col-lg-6">
                    <form class="d-flex align-items-center form-control searchform" id="searchForm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="search-icon feather feather-search">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input class="form-control search-input ps-5" type="text" id="searchInput" placeholder="search" aria-label="Search">
                        <button class="btn btn-closeicon" type="button" >
                            <i class="fa fa-close"></i>
                        </button>
                        <button class="btn btn-search ms-2 searchsubmit" type="button">Search</button>
                    </form>

                    <div id="searchResults"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<!-- side-panal -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <div class="logo">
            <img src="{{ asset('userassets/images/cradial-logo.png') }}" class="logo" />
        </div>
        <!-- <h5 class="offcanvas-title" id="offcanvasExampleLabel">Offcanvas</h5> -->
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">

        <div class="sidepanal-design text-center mb-3">
            <img src="{{ asset('userassets/images/design.png') }}" class="" />
        </div>


        <div class="row">
          

            @php    
                $getslidepanel = json_decode(getslidepanel()->side_panel_banner, true) ?? [];
                
            @endphp

                
            @for ($i = 1; $i <= 6; $i++)

            <div class="col-lg-6 col-sm-6 col-6">
                <a href="{{$getslidepanel["spblink{$i}"]}}">
                <div class="sidepanalproduct">
                    <img src="{{ asset('storage/app/public/') }}/{{$getslidepanel["spb{$i}"]}}" class="img-fluid" style="width:120px" >
                    <p>{{$getslidepanel["sptitle{$i}"]}}</p>
                </div>
            </a>
            </div>
            @endfor

            <!-- <div class="col-lg-6 col-sm-6 col-6">
                <div class="sidepanalproduct">
                    <img src="{{ asset('userassets/images/Necklace Demo Icon.png') }}" class="w-100" />
                    <p>Earrings</p>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6 col-6">
                <div class="sidepanalproduct">
                    <img src="{{ asset('userassets/images/Necklace Demo Icon.png') }}" class="w-100" />
                    <p>Bracelets</p>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6 col-6">
                <div class="sidepanalproduct">
                    <img src="{{ asset('userassets/images/Necklace Demo Icon.png') }}" class="w-100" />
                    <p>Rings</p>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6 col-6">
                <div class="sidepanalproduct">
                    <img src="{{ asset('userassets/images/Necklace Demo Icon.png') }}" class="w-100" />
                    <p>Gift Boxes</p>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6 col-6">
                <div class="sidepanalproduct">
                    <img src="{{ asset('userassets/images/Necklace Demo Icon.png') }}" class="w-100" />
                    <p>Accessories</p>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6 col-6">
                <div class="sidepanalproduct">
                    <img src="{{ asset('userassets/images/Necklace Demo Icon.png') }}" class="w-100" />
                    <p>Other Boxes</p>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6 col-6">
                <div class="sidepanalproduct">
                    <img src="{{ asset('userassets/images/Necklace Demo Icon.png') }}" class="w-100" />
                    <p>Custom Products</p>
                </div>
            </div> -->

        </div>

        <div class="sidepanal-design sidepaneldown text-center mb-3">
            <img src="{{ asset('userassets/images/design.png') }}" class="" />
        </div>

        <div class="sidepanal-flex-button">

            <a href="{{ route('loginsignup') }}">Sign Up</a>

            <span>or</span>

            <a href="{{ route('loginsignup') }}" class="login">Log In </a>

        </div>
    </div>
</div>



</div>



</div>