@extends('master')
@section('title', 'Profile')

@section('content')


    <section class="checkout-section">
        <div class="container">

            <div class="row">
                <div class="col-sm-4">

                </div>

                <div class="col-sm-4">

                    <div class="profile-container mt-5">
                        <a href="{{ route('customerdetail') }}">
                        <img src="{{ asset('userassets/images/icon/Profile-Icon.png') }}" class="profile-icon" alt="Profile Icon">
                        <span class="profile-name">
                            {{ $userdata->first_name ?? session('user_name') }}
                        </span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('orderstatus') }}">
                        <img src="{{ asset('userassets/images/icon/Cart-Icon.png') }}" class="menu-icon" alt="Wishlist Icon">
                        <span class="menu-text">Orders</span>
                        </a>
                    </div>
                    <div class="menu-item" >
                        <a href="{{ route('wishlist') }}">
                        <img src="{{ asset('userassets/images/icon/Wishlist-Icon.png') }}" class="menu-icon" alt="Wishlist Icon">
                        <span class="menu-text">Wishlist</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a href="{{ route('aboutus') }}">
                        <img src="{{ asset('userassets/images/icon/About-Icon.png') }}" class="menu-icon" alt="Wishlist Icon">
                        
                        <span class="menu-text">About Us</span>
                    </a>
                </div>
                <div class="menu-item" >
                    
                    <a href="{{ route('allpolicies') }}">
                        <img src="{{ asset('userassets/images/icon/Policy-Icon.png') }}" class="menu-icon" alt="Wishlist Icon">
                        <span class="menu-text">All Policy</span>
                    </a>
                </div>

                    <div class="logout"><a href="{{ route('userlogout') }}">Log Out</a></div>
                </div>

                <div class="col-sm-4">

                </div>
            </div>

        </div>
    </section>


    <script>
        // function setActive(element) {
        //     document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
        //     element.classList.add('active');
        // }
    </script>

@endsection