@extends('master')
@section('title', 'Signup')

@section('customstyle')
    <style>
        .form-check-input {
  appearance: none;
  -webkit-appearance: none;
  width: 20px;
  height: 20px;
  border: 2px solid #000;
  border-radius: 4px;
  position: relative;
  cursor: pointer;
  margin-right: 8px;
  vertical-align: middle;
}

/* Black background when checked */
.form-check-input:checked {
  background-color: #000;
}

/* Optional checkmark */
.form-check-input:checked::after {
  content: '';
  position: absolute;
  top: 3px;
  left: 6px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}

/* Label alignment */
.form-group.form-check {
  display: flex;
  align-items: flex-start;
}

.form-check-label {
  margin: 0;
}
    </style>
@endsection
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
                <p class="info-text text-center">   </p>
                <form method="post" action="{{ route('checkphoneexists') }}">
                    @csrf
                 
                <div class="login-card">
                    <div class="col-auto">
                        <label for="" class="form-label formlabel-acc">Mobile</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text" style="font-family:'calibri'; color:#8a8a8a">+91</div>
                            </div>
                            <input type="text" name="phone" class="form-control" id="inlineFormInputGroup"
                                placeholder="Phone Number">
                        </div>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="agree" class="form-check-input" id="exampleCheck1">
                        <p class="form-check-label info-text" for="exampleCheck1">I agree to Cradial's Terms and Conditions and Privacy Policy.</p>
                    </div>
                    <!-- <button class="button-login login-button">Send Otp</button> -->
                    <button type="submit" class="button-login login-button text-center">Send Otp</button>
                </div>
                </form>
            </div>
            <div class="col-sm-4">

            </div>
        </div>

    </div>
</section>


@endsection