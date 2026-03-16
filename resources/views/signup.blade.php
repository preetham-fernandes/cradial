@extends('master')
@section('title', 'Signup')

@section('content')


<section class="checkout-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-4">

            </div>

            <div class="col-sm-4">
                <div class="mt-4 mb-3">
                    <img src="{{ asset('userassets/images/breadcumplogo.png') }}" alt="logo" class="logo w-100">
                </div>

                
                <!-- Form Section -->
                <form method="post" action="{{ route('userregister')  }}" class="form-control checkout-form">

                  @csrf
                <div class="mb-3">
                        <label for="" class="form-label formlabel-acc">First Name</label>
                        <input type="text" name="first_name" class="form-control" id="" value="{{ old('first_name') }}">
                        @error('first_name') <p style="color: red;">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label formlabel-acc">Last Name</label>
                        <input type="text" name="last_name" id="last-name" class="form-control" value="{{ old('last_name') }}">
                        @error('last_name') <p style="color: red;">{{ $message }}</p> @enderror
                    </div>
                  
                    <div class="mb-3">
                        <label for="" class="form-label formlabel-acc">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                        @error('email') <p style="color: red;">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label formlabel-acc">Password</label>
                        <input type="text" name="password" id="phone-number" class="form-control" placeholder="">
                        @error('password') <p style="color: red;">{{ $message }}</p> @enderror
                    </div>

                    
                    <button type="submit" class="next-button">Sign Up</button>

                </form>
            </div>
            
            <div class="col-sm-4">

            </div>
        </div>
    </div>
</section>

@endsection