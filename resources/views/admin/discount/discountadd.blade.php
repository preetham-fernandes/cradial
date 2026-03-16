@extends('admin.master')
@section('title','Discount')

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
  <h1>Discount Add</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Discount Add</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
      <div class="row">
      

        <div class="col-lg-12">

          <div class="card">
            <div class="card-body mt-5">
              
              
            <form method="post" action="{{ route('discountsave') }}" enctype="multipart/form-data">
            @csrf

              <div class="row">

                <div class="col-md-6">
                    <div class="mb-3">
                    
                    @if(!empty($fetched->id))
                        <input type="hidden" class="form-control" name="id" value="@if(!empty($fetched->id)){{ $fetched->id }}@endif" >
                    @endif
                  
                        <label class="form-check-label radiocustom" for="gridRadios1">
                            <input class="form-check-input" type="radio" name="discount_type" id="gridRadios1" value="1" @if(!empty($fetched->discount_type)){{ "checked" }}@endif >
                                Percentage 
                                Discount in %
                        </label>

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">


                    
                        <label class="form-check-label radiocustom" for="gridRadios2">
                            <input class="form-check-input " type="radio" name="discount_type" id="gridRadios2" value="2" @if(!empty($fetched->discount_type)){{ "checked" }}@endif >
                                Fixed Amount 
                                Whole Number
                        </label>
                    


                    </div>
                </div>

                <!-- <div class="col-md-4">
                    <div class="mb-3">

                        <label class="form-check-label radiocustom" for="gridRadios3">
                          <input class="form-check-input" type="radio" name="discounttype" id="gridRadios3" value="option1" >
                            Free Delivery 
                            Overide Delivery
                      </label>
                    
                    </div>
                </div> -->
              </div>
              
              <div class="row">
                  
                  <div class="col-md-6">
                      <div class="mb-3">
                          <label>Discount code</label>
                          <input type="text" class="form-control" placeholder="Discount code" name="discount_code" value="@if(!empty($fetched->discount_code)){{ $fetched->discount_code }}@endif" >
                      </div>
                  </div>
                  <div class="col-md-6">
                      <div class="mb-3">
                          <label>Discount Value</label>
                          <input type="text" class="form-control" placeholder="Discount Value" name="discount_value" value="@if(!empty($fetched->discount_value)){{ $fetched->discount_value }}@endif" >
                      </div>
                  </div>

              </div>


              



              <div class="row">


              <div class="col-md-4">
                      <div class="mb-3">
                        <label>Category</label>
                          <select class="form-control" name="category_id" id="category_id">
                              <option value="">Select Category</option>
                            @if(!empty($category))
                                @foreach($category as $cat)
                                    <option value="{{ $cat->id }}" @if(!empty($fetched) && filled($fetched->category_id)){{ $fetched->category_id==$cat->id ? "selected" : "" }}@endif>{{ $cat->category_name }}</option>
                                @endforeach
                            @endif
                          </select>
                      </div>
                  </div>
              
              
                  <div class="col-md-4">
                      <div class="mb-3">
                        @if(!empty($fetched->subcategory_id))
                      <input type="hidden" class="form-control" id="old_subcategory_id" value="@if(!empty($fetched->subcategory_id)){{ $fetched->subcategory_id }}@endif" >
                        @endif

                         <label>Subcategory</label>
                          <select class="form-control" id="subcategory_id" name="subcategory_id">
                      
                          </select>
                      </div>
                  </div>


                  <div class="col-md-4">
                      <div class="mb-3">
                          <label>Status</label>
                          <select class="form-control" name="status">
                              <option value="1" @if(!empty($fetched->status) && $fetched->status==1){{  "selected" }}@endif>Active</option>
                              <option value="2" @if(!empty($fetched->status) && $fetched->status==2){{  "selected" }}@endif>Inactive</option>
                          </select>

                      </div>

                  </div>

                
                  
                  <div class="col-md-12">
                      <div class="mb-3">
                          <label>Description</label>
                          <textarea placeholder="Description" name="description" class="form-control" >@if(!empty($fetched->description)){{ $fetched->description }}@endif</textarea>
                      </div>
                  </div>


              </div>


              <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label>Start On</label>
                          <input type="date" class="form-control" name="start_on" value="@if(!empty($fetched->start_on)){{ $fetched->start_on }}@endif" >
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label>End On</label>
                          <input type="date" class="form-control" name="end_on" value="@if(!empty($fetched->end_on)){{ $fetched->end_on }}@endif" >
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