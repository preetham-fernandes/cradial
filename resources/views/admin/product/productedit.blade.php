@extends('admin.master')
@section('title','Product Edit')

@section('content')



<div class="pagetitle">
  <h1>Product Add</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Product Add</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<form method="post" action="{{ route('producteditsave') }}" enctype="multipart/form-data">
<section class="section">
  <div class="row">
    <div class="col-lg-4">

      <div class="card">
        <div class="card-body pt-3">


          <!-- General Form Elements -->
        
            @csrf
            <div class="row mb-3">

            @if(!empty($products->thumbnail))
              @php 

              $productthumbnaildata = json_decode($products->thumbnail, true);


              @endphp

              @if(!empty($productthumbnaildata))


              @foreach($productthumbnaildata as $prothum)
                <div class="col-sm-6 mb-3 prothumb-item">
                  <input type="hidden" name="old_prothum[]" value="{{$prothum}}" >
                          <img src="{{ asset('storage/app/public/uploads/products') }}/{{$prothum}}" class="img-fluid" style=" border:1px solid #000" >
                          <div class="d-flex justify-content-center mt-1 prothumb">
                              <button type="button" class="btn btn-danger d-flex" on ><i class="ri-delete-bin-5-line"></i></button>
                          </div> 
                  </div>
              @endforeach 

              @endif
              @endif

              


              <div class="col-sm-10 mb-3">
                <label for="formFile" class="form-label">Upload thumbnail</label>
                <input class="form-control" type="file" name="product_thumbnail[]" id="formFile" multiple>
              </div>



              @if(!empty($products->images))
              @php 
              $productdata = json_decode($products->images, true);


              @endphp

              @if(!empty($productdata))
              

              @foreach($productdata as $prodata)
                <div class="col-sm-6 mb-3 prodata-item">
                      <input type="hidden" name="old_prodata[]" value="{{$prodata}}" >
                      <img src="{{ asset('storage/app/public/uploads/products') }}/{{$prodata}}" class="img-fluid" style=" border:1px solid #000" >
                      <div class="d-flex justify-content-center mt-1 prodata">
                          <button type="button" class="btn btn-danger d-flex" on ><i class="ri-delete-bin-5-line"></i></button>
                      </div> 
                  </div>
              @endforeach 

              @endif
              @endif


         
           

              <div class="col-sm-10">
                <label for="formFile" class="form-label">Upload Image</label>
                <input class="form-control" type="file" name="original_product[]" id="formFile" multiple>
              </div>
            </div>







        </div>
      </div>

    </div>

    <div class="col-lg-8">

      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-around mt-3 mb-3">


            <!-- <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" checked="">
                        <label class="form-check-label" for="flexSwitchCheckChecked">Hide from front page</label>
                        </div> -->

            
            @if($products->hidefromfront==1)
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="hidefromfront" id="flexSwitchCheckChecked" checked>
                <label class="form-check-label" for="flexSwitchCheckChecked">Hide from front page</label>
              </div>
            @else
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="hidefromfront" id="flexSwitchCheckChecked" >
                <label class="form-check-label" for="flexSwitchCheckChecked">Inactive</label>
              </div>

            @endif
           
           
            @if($products->hidefromhome==1)
           

              <div class="form-check form-switch">
                <input class="form-check-input" name="hidefromhome" type="checkbox" id="flexSwitchCheckChecked" checked="">
                <label class="form-check-label" for="flexSwitchCheckChecked">Show On Home page</label>
              </div> 
            
            @else
            

              <div class="form-check form-switch">
                <input class="form-check-input" name="hidefromhome" type="checkbox" id="flexSwitchCheckChecked" >
                <label class="form-check-label" for="flexSwitchCheckChecked">Hide from Home page</label>
              </div> 

            @endif
            
            @if($products->status==1)
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckChecked" checked>
                <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
              </div>
            @else
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckChecked" >
                <label class="form-check-label" for="flexSwitchCheckChecked">Inactive</label>
              </div>

            @endif


          </div>


          <!-- Advanced Form Elements -->

          <div class="accordion" id="accordionExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  1. Product Information
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">



                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Title" name="headingtitle" value="{{$products->title}}">
                        <input type="hidden" class="form-control" placeholder="Title" name="id" value="{{$products->id}}" >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Sub title" name="subheadingtitle" value="{{$products->subtitle}}">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    
                    <div class="col-md-12">
                      <div class="mb-3">
                        <textarea placeholder="Description" name="description" class="form-control">{{ $products->description }}</textarea>
                      </div>
                    </div>
                  </div>
                  
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        
                        <input type="hidden" class="form-control" id="fetchsubcategory_id"  value="{{$products->subcategory_id}}">

                        <select class="form-select" id="category_id" name="category_id" aria-label="Default select example">
                          <option selected="">Select Category</option>
                          @if(!empty($category))
                            @foreach($category as $cat)
                              <option value="{{$cat->id}}" @if($products->category_id==$cat->id) selected @endif>{{$cat->category_name}}</option>
                            @endforeach
                          @endif

                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <select class="form-select" id="subcategory_id" name="subcategory_id" aria-label="Default select example">


                        </select>
                      </div>
                    </div>
                  </div>


                  <div class="row">

                    <div class="col-md-9">
                      <div class="mb-3">
                        <label class="me-2">Tags</label>
                        <input type="text" class="form-control" placeholder="Tags" name="tags" value="{{$products->tags}}">
                      </div>
                    </div>


                    <div class="col-md-6">
                      <div class="mb-3">
                      <label class="me-2">Select Colour</label>
                      <select class="form-control" name="color_filter">
                        <option value="">Select Colour</option>
                        <option value="1" {{ ($products->color_filter == '1') ? 'selected' : '' }}>Gold</option>
                        <option value="2" {{ ($products->color_filter == '2') ? 'selected' : '' }}>Rose Gold</option>
                        <option value="3" {{ ($products->color_filter == '3') ? 'selected' : '' }}>Silver</option>
                        <option value="4" {{ ($products->color_filter == '4') ? 'selected' : '' }}>Black Metal</option>
                        <option value="5" {{ ($products->color_filter == '5') ? 'selected' : '' }}>Copper</option>
                        <option value="6" {{ ($products->color_filter == '6') ? 'selected' : '' }}>Oxidised</option>
                        <option value="7" {{ ($products->color_filter == '7') ? 'selected' : '' }}>Multi Colour</option>
                      </select>
                      </div>
                  </div>

                    <!-- <div class="col-md-3">
                                <div class="mb-3">
                                <label class="me-2">Color</label>
                                <input type="text" class="form-control form-control-color" name="" > 
                                </div>
                            </div>
                         -->
                  </div>





                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  2. Details
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">



                  <div class="row">

                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="me-2">Mrp</label>
                        <input type="number" class="form-control" placeholder="Mrp" name="mrp" value="{{$products->mrp}}">
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="me-2">Price</label>
                        <input type="number" class="form-control" placeholder="Price" name="price" value="{{$products->price}}">
                      </div>
                    </div>

                  </div>


                  <div class="row">

                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="me-2">Quantity</label>
                        <input type="text" class="form-control" placeholder="Quantity" name="quantity" value="{{$products->qty}}">
                      </div>
                    </div>

                   


                            <div class="col-md-6">
                              <div class="mb-3">
                              <label class="me-2">Colour Code</label>
                              <input type="text" class="form-control" placeholder="Colour Code" name="color_code" value="{{$products->color_code}}" >
                               
                              </div>
                          </div>


                    <div class="col-md-6">


                      <div class="">
                        <label class="me-2">Serial Number</label>
                      </div>

                      <div class="input-group mb-3">
                        <input type="text" class="form-control" id="serial_number" name="serial_number" placeholder="Serial Number"  value="{{$products->serial_number}}" >
                        <span class="input-group-text " id="copySerial"><i class="ri-file-copy-line"></i></span>
                      </div>
                    </div>

                  </div>


                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  3. Other Description
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">

                @if (!empty($products->other_description))
                  @php
                      $other_description = json_decode($products->other_description, true) ?? [];
                      $titles = $other_description['otherdesc_title'] ?? [];
                      $descriptions = $other_description['otherdesc_description'] ?? [];
                  @endphp

                  @foreach ($titles as $key => $title)
                      <div class="row addotherdesccontainer-item mt-2 p-2">
                          <div class="col-md-5">
                              <label>Title</label>
                              <input type="text" name="otherdesc_title[]" class="form-control" value="{{ $title }}">
                          </div>
                          <div class="col-md-5">
                              <label>Description</label>
                              <input type="text" name="otherdesc_description[]" class="form-control" value="{{ $descriptions[$key] ?? '' }}">
                          </div>
                          <div class="col-md-1 mt-4 ms-1">
                              <button type="button" class="btn btn-danger remove-othdesc">
                                  <i class="ri-delete-bin-5-line"></i>
                              </button>
                          </div>
                      </div>
                  @endforeach
              @endif


                  <div id="addotherdescContainer"></div>


                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black addotherdesc"><i class="bi bi-plus-lg"></i></button>

                    <!-- <button type="submit" class="btn btn-md mt-3 black"  >Save</button> -->

                  </div>



                </div>
              </div>
            </div>


            {{-- <div class="accordion-item">
              <h2 class="accordion-header" id="headingfour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapseThree">
                  4. Colour Varients
                </button>
              </h2>
              <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">

                @php
                  print_r($color_varient);
                @endphp

                  @if(!empty($color_varient))

                    @foreach($color_varient as $cv)
                    <div class="row colorvcontainer-item mt-2 p-2" style="border:1px solid #c1c1c1;">
                      <div class="col-md-4">
                        <label>Title</label>
                        <input type="text" name="color_title[]" value="{{ $cv->varient_title }}" class="form-control">
                      </div>

                      <div class="col-md-4">
                        <label>Color</label>
                        <input type="text" name="color_code[]" value="{{ $cv->varient_color }}" class="form-control">
                      </div>

                      <div class="col-md-2">
                        <button type="button" class="btn btn-danger mt-4 remove-colorvcontainer">
                          <i class="ri-delete-bin-5-line"></i>
                        </button>
                      </div>


                      <div class="col-md-6 mt-4">
                        <label>Thumbnail File</label>
                        <input type="file" name="color_thumbnail_img[]" class="form-control">
                        <input type="hidden" name="old_color_thumbnail_img[]" class="form-control" value="{{$cv->thumbnail_image}}">
                      </div>

                      <div class="col-md-6 mt-4">
                      <img src="{{ asset('storage/app/public/uploads/products') }}/{{$cv->thumbnail_image}}" class="img-fluid" style="width:120px" >
                      </div>

                      <div class="col-md-6 mt-4">
                        <label>Original File</label>
                        <input type="file" name="color_original_img[]" class="form-control">
                        <input type="hidden" name="old_color_original_img[]" class="form-control" value="{{$cv->original_image}}">
                      </div>
                      <div class="col-md-6 mt-4">

                      <img src="{{ asset('storage/app/public/uploads/products') }}/{{$cv->original_image}}" class="img-fluid" style="width:120px" >
                      </div>


                    </div>

                    @endforeach
                  @endif

                  <div id="colorvariantContainer"></div>

                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black addcolorvariants"><i class="bi bi-plus-lg"></i></button>

                    

                  </div>


                </div>
              </div>
            </div> --}}


            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapseThree">
                  4. Bought Together
                </button>
              </h2>
              <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">



                  <div class="row">


                    <div class="col-md-6" id="boughtTogetherContainer">

                     



                      @if(!empty($bought_together))


                      
                      @foreach($bought_together as $btg)
                        <div class="d-flex mt-3 bought-together-item" >
                          <div class="mr-1">
                            <label>Paste Serial Number here </label>
                            <input type="text" name="bought_together[]" value="{{$btg}}" class="form-control">
                          </div>
                          <div class="mt-4 ms-1">
                            <button type="button" class="btn btn-danger remove-bought-together"><i class="ri-delete-bin-5-line"></i></button>
                          </div>
                        </div>
                      @endforeach


                      @endif


                    </div>


                  </div>

                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black" id="addBoughtTogether"><i class="bi bi-plus-lg"></i></button>

                  </div>


                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingfour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapseThree">
                  5. Colour Varients
                </button>
              </h2>
              <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                 
                    

                  <div class="row">

                    <div class="col-md-6" id="newcolorvarientContainer">
                    @if(!empty($color_varient))


                      
                      @foreach($color_varient as $sv)
                        <div class="d-flex mt-3 newcolorvarient-item" >
                          <div class="mr-1">
                            <label>Paste Serial Number here </label>
                            <input type="text" name="color_varient[]" value="{{$sv}}" class="form-control">
                          </div>
                          <div class="mt-4 ms-1">
                            <button type="button" class="btn btn-danger remove-newcolorvarient"><i class="ri-delete-bin-5-line"></i></button>
                          </div>
                        </div>
                      @endforeach


                      @endif
                    </div>



                  </div>

                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black" id="newcolorvarient"><i class="bi bi-plus-lg"></i></button>

                  </div>


                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapseThree">
                  6. Sizes & Other
                </button>
              </h2>
              <div id="collapse6" class="accordion-collapse collapse " aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">


                  <div class="row">
                    <div class="col-md-12 mb-2">
                      <label>Main Title</label>
                      <input type="text" name="size_other_title" value="{{$products->size_other_title}}" class="form-control">
                    </div>
                  </div>


                  @if(!empty($size_varient))

                  @foreach($size_varient as $sv)

                  <div class="row sizevcontainer-item mt-2 p-2" >
                      <div class="col-md-5">
                          <label>Title</label>
                          <input type="text" name="size_title[]" value="{{$sv->varient_title}}" class="form-control" >
                      </div>
                      <div class="col-md-5">
                          <label>Quantity</label>
                          <input type="text" name="size_quantity[]"  value="{{$sv->quantity}}"  class="form-control" >
                      </div>
                      <div class="col-md-1 mt-4 ms-1">
                        <button type="button" class="btn btn-danger remove-sizecontainer">
                          <i class="ri-delete-bin-5-line"></i>
                        </button>
                      </div>
                  </div>
                  @endforeach
                  @endif

                  
                  <div id="addsizevariantContainer"></div>

                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black addsizevariants"><i class="bi bi-plus-lg"></i></button>

                  </div>


                </div>
              </div>
            </div>


            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapseThree">
                  7. Boxes To check
                </button>
              </h2>
              <div id="collapse7" class="accordion-collapse collapse " aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">


                  <div class="row">

                    <div class="col-sm-10">

                      <div class="form-check">
                        <input class="form-check-input" name="anti_tarnish_chain" type="checkbox" id="anti_tarnish_chain" @if($products->is_anti_tarnish_chain==1){{"checked"}} @endif>
                        <label class="form-check-label" for="anti_tarnish_chain">
                          Anti Tarnish Chain (Charm Necklaces)
                        </label>
                      </div>

                      <div class="form-check">
                      <input class="form-check-input" name="anti_tarnish_hook" type="checkbox" id="anti_tarnish_hook" 
                      @if($products->is_anti_tarnish_hook == 1){{"checked"}} @endif>

                        <label class="form-check-label" for="anti_tarnish_hook">
                          Anti Tarnish Hook (Charm Earnings)
                        </label>
                      </div>


                      <div class="form-check">
                        
                        <input class="form-check-input" name="is_custom_bracelet"  type="checkbox"  id="is_custom_bracelet"  @if($products->is_custom_bracelet==1){{ "checked"; }}@endif>
                        
                        <label class="form-check-label" for="bracelet_customised">
                          Bracelet can be customised
                        </label>
                        <br>
                        @if($products->customize_bracelet)
                        <img src="{{ asset('storage/app/public/uploads/products') }}/{{$products->customize_bracelet}}" class="img-fluid" style="width:120px" >
                        @endif
                      </div>

                      <input class="form-control bcustomised"  name="bracelet_customised" type="file">

                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_how_to_wear" name="is_how_to_wear" @if($products->is_how_to_wear==1){{ "checked"; }}@endif>
                        <label class="form-check-label" for="is_how_to_wear">
                          How to wear (Description)
                        </label>
                        <br>
                        @if($products->how_to_wear)
                        <img src="{{ asset('storage/app/public/uploads/products') }}/{{$products->how_to_wear}}" class="img-fluid" style="width:120px" >
                        @endif
                      </div>

                      <div class="col-md-12 mb-2 how_to_wear">
                         <label>Title</label>
                      <input type="text" name="how_to_wear_title" class="form-control" value="{{$products->how_to_wear_title}}">
                      </div>

                      <input class="form-control how_to_wear" name="how_to_wear_file" type="file">
                      

                      <div class="form-check">
                        <input class="form-check-input" name="is_charm_bracelet" type="checkbox" id="is_charm_bracelet" @if($products->is_charm_bracelet==1){{"checked"}} @endif>
                        <label class="form-check-label" for="is_charm_bracelet">
                          Is this a Charm Bracelet
                        </label>
                      </div>


                      <div class="form-check">
                        <input class="form-check-input" name="is_regular_polish" type="checkbox" id="is_regular_polish" @if($products->is_regular_polish==1){{"checked"}} @endif>
                        <label class="form-check-label" for="is_regular_polish">
                          Is this a Regular Polish
                        </label>
                      </div>
                      
                      <div class="form-check">
                        <input class="form-check-input" name="is_stainless_steel" type="checkbox" id="is_stainless_steel" @if($products->is_stainless_steel==1){{"checked"}} @endif>
                        <label class="form-check-label" for="is_stainless_steel">
                          Is this a Stainless Steel
                        </label>
                      </div>
                     
                      <div class="form-check">
                        <input class="form-check-input" name="is_high_quality" type="checkbox" id="is_high_quality" @if($products->is_high_quality==1){{"checked"}} @endif>
                        <label class="form-check-label" for="is_high_quality">
                          Is this a High Quality
                        </label>
                      </div>

                      <!-- <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="delivery_time" id="delivery_time" checked="">
                        <label class="form-check-label" for="delivery_time">
                          Delivery Time
                        </label>
                      </div> -->

                    </div>




                  </div>






                </div>
              </div>
            </div>


            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapseThree">
                  8. Alphabet / Zodiac
                </button>
              </h2>
              <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">



                  <div class="row">
                    <div class="col-md-12 mb-2">
                      <label>Main Title</label>
                      <input type="text" name="alpha_zo_main_title" value="{{$products->alpha_zo_main_title}}" class="form-control">
                    </div>
                  </div>

                  @if(!empty($alpha_varient))
                    @foreach($alpha_varient as $av)
                    <div class="row zodiaalphjew-item mt-2" style="border:1px solid #000; padding:10px">
                        <div class="col-md-9">
                            <label> Alphabet/ Zodiac</label>
                            <input type="text" name="alphabet_title[]" class="form-control" value="{{$av->varient_title}}" >
                        </div>
                        <div class="col-md-2 mt-4 ms-1">
                          <button type="button" class="btn btn-danger remove-zodiaalphjew">
                            <i class="ri-delete-bin-5-line"></i>
                          </button>
                        </div>
                        <div class="col-md-6">
                          <label> Quantity</label>
                          <input type="number" name="alphabet_quantity[]" class="form-control" value="{{$av->quantity}}" >
                        </div>
                        {{-- <div class="col-md-6">
                            
                          <label>Thumbnail File</label>
                          <input type="file" name="alphabet_thumbnail[]" class="form-control" >
                          <input type="hidden" name="old_alphabet_thumbnail[]" value="{{$av->thumbnail_image}}" class="form-control" >
                        </div>
                        
                        <div class="col-md-6">
                          <img src="{{ asset('storage/app/public/uploads/products') }}/{{$av->thumbnail_image}}" class="img-fluid" style="width:120px" >
                            
                        </div> --}}



                        
                        <div class="col-md-6">
                            <label>Images</label>
                            <input type="file" name="alphabet_image[]" class="form-control" >
                            <input type="hidden" name="old_alphabet_image[]" value="{{$av->original_image}}" class="form-control" >
                        </div>

                        <div class="col-md-6">
                          <img src="{{ asset('storage/app/public/uploads/products') }}/{{$av->original_image}}" class="img-fluid" style="width:120px" >
                            
                        </div>

                        
                    </div>
                    @endforeach

                  @endif
                  

                  <div id="zodiaalphjewcontainer"></div>


                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black zodiacalphaaddbtn"><i class="bi bi-plus-lg"></i></button>



                  </div>

                </div>


              </div>
            </div>
          </div>


          <!-- <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapseThree">
                      9. Faqs
                    </button>
                  </h2>
                  <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                 
                          
                          <div class="row">

                          <div class="col-sm-10">

                            <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="gridCheck1">
                            <label class="form-check-label" for="gridCheck1">
                                Do you want to add Faq for this ?
                            </label>
                            </div>
                            </div>
                            </div>

                            <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected="">Select Category</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected="">Select SubCategory</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        

                          <button type="submit" class="btn btn-md mt-3 black"  >Save</button>
                          
                    
                    </div>
                  </div>
                </div> -->




          

          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary mt-3">Submit</button>
          </div>

          <!-- <button type="submit" class="btn btn-md mt-3 black"  >Save</button> -->


        </div>
      </div>
    </div>



  </div>




  

  </div>
  </div>

  </div>
  </div>
</section>

</form><!-- End General Form Elements -->

@endsection



@section('customscript')
<script>
  
  $(document).ready(function() {

    $('#category_id').trigger('change');
    




    $("#is_how_to_wear").click(function() {
      if ($(this).is(':checked')) {
        $(".how_to_wear").show();
      } else {
        $(".how_to_wear").hide();
      }
    });


    $("#bracelet_customised").click(function() {
      if ($(this).is(':checked')) {
        $(".bcustomised").show();
      } else {
        $(".bcustomised").hide();
      }
    });
  });

  
  $('#category_id').on('change', function() {
      var category_id = $(this).val();
      var subcategory_id = $('#fetchsubcategory_id').val();
      if (category_id) {
        $.ajax({
          url: "{{ url('getsubcategory') }}/" + category_id,
          type: "GET",
          dataType: "json",
          success: function(data) {
            
            // console.log(data.subcategory);
            
            $('#subcategory_id').empty();
            $('#subcategory_id').append('<option value="">Select Subcategory</option>');
            
            $.each(data.subcategory, function(key, value) {
              if(subcategory_id==value.id){
                $('#subcategory_id').append('<option value="' + value.id + '" selected>' + value.category_name + '</option>');
              }else{
              $('#subcategory_id').append('<option value="' + value.id + '">' + value.category_name + '</option>');
              }
            });
          }
        });
      } else {
        $('#subcategory_id').empty();
      }
    });



  $(document).ready(function() {

    // Add new input field
    $("#addBoughtTogether").click(function() {
      let newInput = `
          <div class="d-flex mt-3 bought-together-item">
            <div class="mr-1">
              <label>Paste Serial Number here </label>
              <input type="text" name="bought_together[]" class="form-control">
            </div>
            <div class="mt-4 ms-1">
              <button type="button" class="btn btn-danger remove-bought-together">
                <i class="ri-delete-bin-5-line"></i>
              </button>
            </div>
        </div>`;
      $("#boughtTogetherContainer").append(newInput);
    });

    // Remove input field
    $(document).on("click", ".remove-bought-together", function() {
      $(this).closest(".bought-together-item").remove();
    });


   
    // Add new input field
    $("#newcolorvarient").click(function() {
      let newInput = `
          <div class="d-flex mt-3 newcolorvarient-item">
            <div class="mr-1">
              <label>Paste Serial Number here </label>
              <input type="text" name="color_varient[]" class="form-control">
            </div>
            <div class="mt-4 ms-1">
              <button type="button" class="btn btn-danger remove-newcolorvarient">
                <i class="ri-delete-bin-5-line"></i>
              </button>
            </div>
        </div>`;
      $("#newcolorvarientContainer").append(newInput);
    });

    // Remove input field
    $(document).on("click", ".remove-newcolorvarient", function() {
      $(this).closest(".newcolorvarient-item").remove();
    });



    $(".addcolorvariants").click(function() {
      let newInput1 = `
          <div class="row colorvcontainer-item mt-2 p-2" style="border:1px solid #c1c1c1;">
            <div class="col-md-4">
                <label>Title</label>
                <input type="text" name="color_title[]" class="form-control" >
              </div>
             
              <div class="col-md-4">
                <label>Color</label>
                <input type="text" name="color_code[]" class="form-control" >
              </div>

              <div class="col-md-2">
              <button type="button" class="btn btn-danger mt-4 remove-colorvcontainer">
                <i class="ri-delete-bin-5-line"></i>
              </button>
              </div>


              <div class="col-md-6 mt-4">
                <label>Thumbnail File</label>
                <input type="file" name="color_thumbnail_img[]" class="form-control" >
              </div>

              <div class="col-md-6 mt-4"></div>
              
              <div class="col-md-6 mt-4">
                <label>Original File</label>
                <input type="file" name="color_original_img[]" class="form-control" >
              </div>
              <div class="col-md-6 mt-4"></div>


          </div>`;


      $("#colorvariantContainer").append(newInput1);
    });

    // Remove input field
    $(document).on("click", ".remove-colorvcontainer", function() {
      $(this).closest(".colorvcontainer-item").remove();
    });




    $(".addsizevariants").click(function() {

      // alert('ok');
      let newInput1 = `
          <div class="row sizevcontainer-item mt-2 p-2" >
              <div class="col-md-5">
                  <label>Title</label>
                  <input type="text" name="size_title[]" class="form-control" >
              </div>
              <div class="col-md-5">
                  <label>Quantity</label>
                  <input type="text" name="size_quantity[]" class="form-control" >
              </div>
              <div class="col-md-1 mt-4 ms-1">
                <button type="button" class="btn btn-danger remove-sizecontainer">
                  <i class="ri-delete-bin-5-line"></i>
                </button>
              </div>

          </div>`;


      $("#addsizevariantContainer").append(newInput1);
    });

    // Remove input field
    $(document).on("click", ".remove-sizecontainer", function() {
      $(this).closest(".sizevcontainer-item").remove();
    });


    


    $(".addotherdesc").click(function() {

      // alert('ok');
      let newInput1 = `
              <div class="row addotherdesccontainer-item mt-2 p-2" >
                  <div class="col-md-5">
                      <label>Title</label>
                      <input type="text" name="otherdesc_title[]" class="form-control" >
                  </div>
                  <div class="col-md-5">
                      <label>Description</label>
                      <input type="text" name="otherdesc_description[]" class="form-control" >
                  </div>

                  <div class="col-md-1 mt-4 ms-1">
                    <button type="button" class="btn btn-danger remove-othdesc">
                      <i class="ri-delete-bin-5-line"></i>
                    </button>
                  </div>
                

              </div>`;


      $("#addotherdescContainer").append(newInput1);
    });

    // Remove input field
    $(document).on("click", ".remove-othdesc", function() {
      $(this).closest(".addotherdesccontainer-item").remove();
    });




    $(".zodiacalphaaddbtn").click(function() {

      // alert('ok');
      let newInput1 = `
        <div class="row zodiaalphjew-item mt-2" style="border:1px solid #000; padding:10px">
                        <div class="col-md-9">
                            <label> Alphabet/ Zodiac</label>
                            <input type="text" name="alphabet_title[]" class="form-control" value="" >
                        </div>
                        <div class="col-md-2 mt-4 ms-1">
                          <button type="button" class="btn btn-danger remove-zodiaalphjew">
                            <i class="ri-delete-bin-5-line"></i>
                          </button>
                        </div>
                        <div class="col-md-6">
                            <label>Quantity</label>
                            <input type="number" name="alphabet_quantity[]" class="form-control" value="">
                        </div>
                
                        
                        <div class="col-md-6">
                            <label>Images</label>
                            <input type="file" name="alphabet_image[]" class="form-control" >
                        </div>

                       
                        
                    </div>`;


      $("#zodiaalphjewcontainer").append(newInput1);
    });

    // Remove input field
    $(document).on("click", ".remove-zodiaalphjew", function() {
      $(this).closest(".zodiaalphjew-item").remove();
    });
  
  
  
    $(document).on("click", ".prothumb", function() {
      $(this).closest(".prothumb-item").remove();
    });
  
    $(document).on("click", ".prodata", function() {
      $(this).closest(".prodata-item").remove();
    });


  });


  document.getElementById('copySerial').addEventListener('click', function () {
    var serialInput = document.getElementById('serial_number');
    serialInput.select();
    serialInput.setSelectionRange(0, 99999); // For mobile devices

    navigator.clipboard.writeText(serialInput.value)
        .then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Serial number copied to clipboard!',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
        })
        .catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'Failed to copy: ' + err,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
        });
});

</script>

@endsection