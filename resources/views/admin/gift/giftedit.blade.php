@extends('admin.master')
@section('title','Gift Box')

@section('customstyle')

<style>
    .rowdata{
      border: 1px solid #ccc;
      padding: 10px;
      margin-bottom: 10px;
    }
  </style>

@endsection

@section('content')



<div class="pagetitle">
  <h1>Gift Box Edit</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Gift Box Edit</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
      <div class="row">
      

        <div class="col-lg-12">

          <div class="card">
            <div class="card-body mt-5">
              
              
            <form method="post" action="{{ route('giftboxsave') }}" enctype="multipart/form-data">
              @csrf 
              <div class="row">
                  <div class="col-md-3">
                      <div class="mb-3">
                          <input type="text" class="form-control" placeholder="Gift Box name" name="giftbox_title" value="@if(!empty($fetched->giftbox_title)){{$fetched->giftbox_title}}@endif" >
                          <input type="hidden" class="form-control" placeholder="Gift Box name" name="id" value="@if(!empty($fetched->id)){{$fetched->id}}@endif" >
                      </div>
                  </div>

                  <div class="col-md-3">
                      <div class="mb-3">
                          <input type="text" class="form-control" placeholder="Subtitle" name="giftbox_subtitle" value="@if(!empty($fetched->giftbox_subtitle)){{$fetched->giftbox_subtitle}}@endif">
                      </div>
                  </div>

                  <div class="col-md-3">
                      <div class="mb-3">
                          <input type="text" class="form-control" placeholder="MRP" name="mrp" value="@if(!empty($fetched->mrp)){{$fetched->mrp}}@endif" >
                      </div>
                  </div>

                  <div class="col-md-3">
                      <div class="mb-3">
                          <input type="text" class="form-control" placeholder="Final Price" name="final_price" value="@if(!empty($fetched->final_price)){{$fetched->final_price}}@endif" >
                      </div>
                  </div>
              </div>

              <div class="row">
                  
                  <div class="col-md-12">
                      <div class="mb-3">
                          <textarea placeholder="Description" name="short_description" class="form-control" >@if(!empty($fetched->short_description)){{$fetched->short_description}}@endif</textarea>
                      </div>
                  </div>
              </div>

                
              <div class="row">
                  
                  <div class="col-md-4">
                      <div class="mb-3">
                      <label class="me-2">Thumbnail</label>
                      <input type="file" class="form-control" name="thumbnail" >
                      <input type="hidden" class="form-control" name="thumbnail_old" value="{{$fetched->thumbnail}}" >
                    </div>
                  </div>
                  
                  @if(!empty($fetched->thumbnail))
                  <div class="col-md-2">
                        <div class="mb-3" >
                          <img src="{{ asset('storage/app/public/uploads/giftbox') }}/{{$fetched->thumbnail}}" class="img-fluid" >
                        </div>
                    </div>
                  @endif

                  

              </div>


              <div class="row">
                  
                  <div class="col-md-4">
                      <div class="mb-3">
                      <label class="me-2">Giftbox Multiple Images</label>
                      <input type="file" class="form-control" name="giftbox_images[]" multiple>
                    </div>
                  </div>

                  <div class="col-md-8"></div>
                  
                  @if(!empty($fetched->giftbox_images))
                    @php 
                        $productdata = json_decode($fetched->giftbox_images, true);
                    @endphp
                    @if(!empty($productdata))
                    
                        @foreach($productdata as $prodata)
                          <div class="col-sm-2 mb-3 prodata-item">
                                <input type="hidden" name="old_prodata[]" value="{{$prodata}}" >
                                <img src="{{ asset('storage/app/public/uploads/giftbox') }}/{{$prodata}}" class="img-fluid" style="border:1px solid #000" >
                                <div class="d-flex justify-content-center mt-1 prodata">
                                    <button type="button" class="btn btn-danger d-flex" on ><i class="ri-delete-bin-5-line"></i></button>
                                </div> 
                            </div>
                        @endforeach 

                    @endif
                  @endif

                  

              </div>


              <div class="row">
                  
                  {{-- <div class="col-md-12">
                      <div class="mb-3">
                      <label class="me-2">Description: </label>
                      <textarea name="description" class="form-control" placeholder="description">@if(!empty($fetched->description)){{$fetched->description}}@endif</textarea>
                      </div>
                  </div> --}}

                  <div class="col-md-4">
                      <div class="mb-3">
                      <label class="me-2">How To customise</label>
                      <input type="file" class="form-control" name="customize_file" >
                      <input type="hidden" class="form-control" name="customize_file_old" value="{{$fetched->customize_file}}" >
                      </div>
                  </div>

                  @if(!empty($fetched->thumbnail))
                    <div class="col-md-2">
                        <div class="mb-3" >
                        <img src="{{ asset('storage/app/public/uploads/giftbox') }}/{{$fetched->customize_file}}" class="img-fluid" >
                        </div>
                    </div>
                  @endif

              </div>


              <div class="row">
                <div class="col-md-12">
                  <div class="mb-3">
                    <label class="me-2">Other Description</label>
                    <div id="description-container">
                      <!-- Default Row -->
                      @if(!empty($fetched->multiple_description))
                      @php
                          $multiple_description = json_decode($fetched->multiple_description, true);
                      @endphp

                      @if(!empty($multiple_description['title']))
                        @foreach($multiple_description['title'] as $key => $title)
                            <div class="row mb-2">
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="title[]" value="{{ $title }}" placeholder="Enter Title">
                                </div>
                                <div class="col-md-7">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="description[]" value="{{ $multiple_description['description'][$key] }}" placeholder="Enter Description">
                                        <button type="button" class="btn btn-danger btn-sm remove-row">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                      @endif
                  @endif



                    </div>
                    <button type="button" id="add-more-btn" class="btn btn-sm btn-primary">
                      <i class="bi bi-plus-lg"></i> Add More
                    </button>
                  </div>
                </div>
              </div>


              
              
              <div class="row">
                <div class="col-md-12">
                  <div id="gift-container">
                    <!-- Default Gift Row -->
                  
                  @if(!empty($giftbox_category))
                    @foreach($giftbox_category as $category)
                    <div class="mb-3 rowdata" data-gift-index="{{$loop->iteration}}">
                      <label class="me-2">Gift {{$loop->iteration}}:</label>
                      <div class="row">
                        <div class="col-md-6">
                          
                          <input type="text" class="form-control" name="category_title[{{$loop->iteration}}]" placeholder="Title" value="{{ $category->title }}" fdprocessedid="flda8n">
                        </div>
                        <div class="col-md-6">
                          <input type="text" class="form-control" name="category_subtitle[{{$loop->iteration}}]" placeholder="Sub Title" value="{{ $category->sub_title }}" fdprocessedid="v30opr">
                        </div>
                      </div>
                      <div class="product-container">
                        @php

                          $catproduct =  json_decode($category->products);
                          
                        @endphp

                        @if(!empty($catproduct))
                        @foreach($catproduct as $product)
                        <div class="row productdata mt-2" data-product-index="{{$loop->iteration}}">
                          <div class="col-md-1">
                            <button type="button" class="remove-product btn btn-danger btn-sm mt-4" fdprocessedid="dx2kb">
                              <i class="bi bi-trash"></i>
                            </button>
                          </div>

                          <div class="col-md-3">
                            <label>Product Images</label>
                            <input type="file" class="form-control" name="product_image[{{$loop->parent->iteration}}][]" >
                            <input type="hidden" class="form-control" name="old_product_image[{{$loop->parent->iteration}}][]" value="{{ $product->product_image}}" >
                          </div>
                          <div class="col-md-2">
                            <img src="{{ asset('storage/app/public/uploads/giftbox/') }}/{{ $product->product_image}}" class="img-fluid" >
                          </div>
                          <div class="col-md-6">
                          <input type="hidden" class="form-control" name="gid[{{$loop->parent->iteration}}][]" value="{{ $product->gid }}" placeholder="id">
                            <input type="text" class="form-control" name="qty[{{$loop->parent->iteration}}][]" placeholder="Qty" value="{{ $product->qty }}">

                            
                          </div>
                        </div>
                        @endforeach
                        @endif


                      </div>
                      <button type="button" class="add-more-product btn btn-primary btn-sm mt-2" fdprocessedid="le2uj">
                        <i class="bi bi-plus-lg"></i> Add More Product
                      </button>
                      <button type="button" class="btn btn-danger btn-sm mt-2 remove-row-category" fdprocessedid="ddqdh">
                        <i class="bi bi-trash"></i> Remove Gift
                      </button>
                    </div>
                    @endforeach
                    @endif
                  </div>
                  <!-- Add More Button -->
                  <div id="add-button-container">
                    <button type="button" id="add-more-gift" class="btn btn-primary btn-sm mt-2">
                      <i class="bi bi-plus-lg"></i> Add gift
                    </button>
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

  
      // Function to add new rows
  document.getElementById("add-more-btn").addEventListener("click", function () {
    const container = document.getElementById("description-container");

    // Create a new row with input fields and a remove button
    const newRow = document.createElement("div");
    newRow.className = "row mb-2";
    newRow.innerHTML = `
      <div class="col-md-5">
        <input type="text" class="form-control" name="title[]" placeholder="Enter Title">
      </div>
      <div class="col-md-7">
        <div class="input-group">
          <input type="text" class="form-control" name="description[]" placeholder="Enter Description">
          <button type="button" class="btn btn-danger btn-sm remove-row">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </div>
    `;


    // Append the new row to the container
    container.appendChild(newRow);

    // Attach event listener to the new "Remove" button
    newRow.querySelector(".remove-row").addEventListener("click", function () {
      newRow.remove();
    });
  });

  // Attach event listener to existing "Remove" buttons
  document.querySelectorAll(".remove-row").forEach(button => {
    button.addEventListener("click", function () {
      button.closest(".row").remove();
    });
  });
  document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById("gift-container");
    let giftIndex = container.children.length;

    // Add more gift
    document.getElementById("add-more-gift").addEventListener("click", function () {
        const giftCount = ++giftIndex;

        // Create a new gift row
        const newRow = document.createElement("div");
        newRow.className = "mb-3 rowdata";
        newRow.dataset.giftIndex = giftCount;
        newRow.innerHTML = `
          <label class="me-2">Gift ${giftCount}:</label>
          <div class="row">
            <div class="col-md-6">
              <input type="text" class="form-control" name="category_title[${giftCount}]" placeholder="Title">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" name="category_subtitle[${giftCount}]" placeholder="Sub Title">
            </div>
          </div>
          <div class="product-container">
            <div class="row productdata mt-2" data-product-index="1">
              <div class="col-md-6">
                <label>Product Images</label>
                <input type="file" class="form-control" name="product_image[${giftCount}][]" >
              </div>
              <div class="col-md-6">
                <input type="hidden" class="form-control" name="gid[${giftCount}][]" value="1" placeholder="id">
                <input type="text" class="form-control" name="qty[${giftCount}][]" placeholder="Qty">
              </div>
            </div>
          </div>
          <button type="button" class="add-more-product btn btn-primary btn-sm mt-2">
            <i class="bi bi-plus-lg"></i> Add More Product
          </button>
          <button type="button" class="btn btn-danger btn-sm mt-2 remove-row-category">
            <i class="bi bi-trash"></i> Remove Gift
          </button>
        `;
        container.appendChild(newRow);
    });

    // Event delegation for dynamically added buttons
    container.addEventListener("click", function (event) {
        if (event.target.classList.contains("remove-row-category")) {
            event.target.closest(".rowdata").remove();
        }

        if (event.target.classList.contains("add-more-product")) {
            const giftRow = event.target.closest(".rowdata");
            const giftIndex = giftRow.dataset.giftIndex;
            const productContainer = giftRow.querySelector(".product-container");
            const productCount = productContainer.querySelectorAll(".productdata").length+1;


            console.log(productCount);

            const newProductRow = document.createElement("div");
            newProductRow.className = "row productdata mt-2";
            newProductRow.dataset.productIndex = productCount;
            newProductRow.innerHTML = `
              <div class="col-md-1">
                <button type="button" class="remove-product btn btn-danger btn-sm mt-4">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
              <div class="col-md-5">
                <label>Product Image</label>
                <input type="file" class="form-control" name="product_image[${giftIndex}][]" >
              </div>
              <div class="col-md-6">
                <label>Qty</label>
                <input type="hidden" class="form-control" name="gid[${giftIndex}][]" value="${productCount}" placeholder="id">
                <input type="text" class="form-control" name="qty[${giftIndex}][]" placeholder="Qty">
              </div>
            `;
            productContainer.appendChild(newProductRow);
        }

        if (event.target.closest(".remove-product")) {
            event.target.closest(".productdata").remove();
        }
    });
});

$(document).on("click", ".prodata", function() {
  $(this).closest(".prodata-item").remove();
});


</script>
@endsection
