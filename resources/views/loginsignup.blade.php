@extends('master')
@section('title', 'Login Signup')

@section('content')


<section class="checkout-section">
    <div class="container">

        <div class="row">
            <div class="col-sm-4">

            </div>

            <div class="col-sm-4">
                <div class="mt-4">
                    <img src="{{ asset('userassets/images/breadcumplogo.png') }}" alt="logo" class="logo w-100">
                </div>
                <div class="login-card text-center">
                    
                    <p class="info-text">Log In / Sign Up</p>
                    <a href="{{ route('sendotp') }}"  class="button-login signup-button">Log In / Sign Up</a>
                </div>
            </div>

            <div class="col-sm-4">

            </div>
        </div>

    </div>
</section>


@endsection