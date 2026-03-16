@extends('admin.master')
@section('title','Orders')

@section('customstyle')

<style>
    .radiocustom{
        border: 1px solid #bdbdbd;
        padding: 11px 32px;
    }
</style>
@endsection
@section('content')



<div class="pagetitle">
  <h1>Orders Add</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Orders Add</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
      <div class="row">
      

        <div class="col-lg-12">

          <div class="card">
            <div class="card-body mt-5">
              
              
            <form method="post" action="{{ route('orderssave') }}" enctype="multipart/form-data">
            @csrf

              
              <div class="row">
                  
                  <div class="col-md-6">
                      <div class="mb-3">
                          <label>Product Type</label>
                          <input type="text" class="form-control" placeholder="Product Type" name="product_type" value="@if(!empty($fetched->product_type)){{ $fetched->product_type }}@endif" >
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="mb-3">
                          <label>Quantity</label>
                          <input type="text" class="form-control" placeholder="Quantity" name="quantity" value="@if(!empty($fetched->quantity)){{ $fetched->quantity }}@endif" >
                      </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                        <label>Age Group</label>
                        <input type="text" class="form-control" placeholder="Age Group" name="agegroup" value="@if(!empty($fetched->agegroup)){{ $fetched->agegroup }}@endif" >
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                        <label>Hand Size</label>
                        <input type="text" class="form-control" placeholder="Hand Size" name="handsize" value="@if(!empty($fetched->handsize)){{ $fetched->handsize }}@endif" >
                  </div>
                  </div>

                  
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label>Product Description</label>
                            <textarea placeholder="Product Description" name="productdescription" class="form-control" >@if(!empty($fetched->productdescription)){{ $fetched->productdescription }}@endif</textarea>
                        </div>
                    </div>
                </div>

              </div>

                <div class="d-flex justify-content-center">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
            </div>
          </div>

        </div>
      </div>
    </section>

@endsection


@section('customscript')
    <script>
        $(document).ready(function(){

            $('#category_id').trigger('change');

        });

            $('#category_id').change(function(){
                
                var category_id = $(this).val();
                var old_subcategory_id = $("#old_subcategory_id").val();

                $('#subcategory_id').empty("");

                $.ajax({
                    url: "{{ route('getsubcategory') }}",
                    type: "POST",
                    data: {
                        category_id: category_id,
                        old_subcategory_id: old_subcategory_id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response){

                        $('#subcategory_id').html(response);
                        
                    }
                });
            });
     
    </script>

@endsection