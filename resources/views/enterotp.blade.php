@extends('master')
@section('title', 'Enter otp')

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
                 <!-- <div class="col-auto">
                        <p for="" class="form-label">OTP</p>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">+91</div>
                            </div>
                            <input type="text" class="form-control" id="inlineFormInputGroup"
                                placeholder="Phone Number">
                        </div>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                        <p class="form-check-label" for="exampleCheck1">I agree to Cradial's Terms and Conditions and
                            Privacy Policy.</p>
                    </div>
                    <button class="button-login login-button">Send Otp</button> -->

                    <form method="post" action="{{ route('verifyotp') }}">
                        @csrf
                        <p class="info-text">
                            Please check your WhatsApp messages to retrieve the OTP and complete the process.
                        </p>

                    

                        <div class="otp-inputs">
                            <input type="text" name="otp1" maxlength="1" required autocomplete="off">
                            <input type="text" name="otp2" maxlength="1" required autocomplete="off">
                            <input type="text" name="otp3" maxlength="1" required autocomplete="off">
                            <input type="text" name="otp4" maxlength="1" required autocomplete="off">
                        </div>
                        <div class="action-links">
                            <a href="{{ route('sendotp') }}">Edit Number</a>
                            <a href="{{ route('resendotp') }}">Resend OTP</a>
                        </div>
                        <button type="submit" class="button-login login-button">Verify OTP</button>
                    </form>
                </div>
            </div>
            <div class="col-sm-4">

            </div>
        </div>

    </div>
</section>


@endsection


@section('customscript')

<script>
    $(document).ready(function () {
        // Focus on the next input when the user presses Enter
        $('input').on('keydown', function (e) {
            if (e.key === 'Enter') {
                let nextInput = $(this).next('input');
                if (nextInput.length) {
                    nextInput.focus();
                }
            }

            // Move focus to the previous input on Backspace if current is empty
            if (e.key === 'Backspace' && $(this).val().length === 0) {
                let prevInput = $(this).prev('input');
                if (prevInput.length) {
                    prevInput.focus();
                }
            }
        });

        // Move focus to the next input when the user types a value
        $('input').on('input', function () {
            let nextInput = $(this).next('input');
            if (nextInput.length && $(this).val().length >= $(this).attr('maxlength')) {
                nextInput.focus();
            }
        });
    });

</script>
@endsection