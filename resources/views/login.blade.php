@extends('master')
@section('title', 'Login')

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

                <p class="info-text">
                       Already have an account? 
                    </p>
                
                <!-- Form Section -->
                <form method="post" action="{{ route('userlogin') }}" class="form-control checkout-form">

                  @csrf
                    <div class="mb-3">
                        <label for="" class="form-label formlabel-acc">Email</label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label  formlabel-acc">Password</label>
                        <input type="text" name="password" id="phone-number" class="form-control" placeholder="">
                    </div>
                    

                    <button type="submit" class="next-button">Login</button>

                </form>
            </div>
            
            <div class="col-sm-4">

            </div>
        </div>
    </div>
</section>

@endsection