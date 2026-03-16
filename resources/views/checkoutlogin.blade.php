@extends('master')
@section('title', 'Checkout')

@section('content')


<section class="checkout-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-4">

            </div>

            <div class="col-sm-4">
                

                <!-- <p><a href="{{ route('loginsignup') }}">Login</a> for faster checkout</p> -->
                <!-- Form Section -->


                   <form method="post" action="{{ route('checkforaddress') }}" class="profileform checkout-form">
                    @csrf
                    <!-- <a href="#" class="back-link">&lt; Back</a> -->
                    <div class="profile-header">
                        <img src="{{ asset('userassets/images/icon/Profile-Icon.png') }}" alt="Profile Icon">
                        <!-- <div class="name">Sanjana Phutane</div> -->

                        <input type="text" name="first_name" class="form-control"
                            id="first_name" placeholder="Enter First Name"
                            value="<?= isset($checkforuser) ? htmlspecialchars($checkforuser->first_name, ENT_QUOTES, 'UTF-8') : ''; ?>">

                    </div>
                    <!-- Form Section -->



                    <div class="mb-3">
                        <label for="" class="form-label">Last Name</label>
                        <input type="text" name="last_name" id="last-name" class="form-control" placeholder="Last Name"
                            value="<?= isset($checkforuser) ? htmlspecialchars($checkforuser->last_name, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="Email"
                            value="<?= isset($checkforuser) ? htmlspecialchars($checkforuser->email, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone-number" class="form-label">Phone Number</label>

                        <div class="input-group">
                            <span class="input-group-text">+91</span>
                            <input type="text" name="mobile" id="phone-number" class="form-control phone-number" placeholder="Mobile Number"
                                value="<?= isset($checkforuser) ? htmlspecialchars($checkforuser->mobile, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>


                        <input type="text" name="address" id="address" class="form-control" placeholder="Address"
                            value="<?= isset($checkforuser) ? htmlspecialchars($checkforuser->address, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                    </div>
                    {{-- <div class="mb-3">
                        <label for="" class="form-label">State</label>
                        <input type="text" name="state" id="state" class="form-control" placeholder="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <input type="text" name="city" id="city" class="form-control" placeholder="">
                    </div> --}}
                    <div class="mb-3">
                        <label for="" class="form-label">Pin Code</label>
                        <input type="text" name="pincode" id="pin-code" class="form-control" placeholder="Pincode"

                            value="<?= isset($checkforuser) ? htmlspecialchars($checkforuser->pincode, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                    </div>

                    <button type="submit" class="next-button">Save</button>

                </form>


              
            </div>
            
            <div class="col-sm-4">

            </div>
        </div>
    </div>
</section>

@endsection