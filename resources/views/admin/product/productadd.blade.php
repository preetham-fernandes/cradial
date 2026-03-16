@extends('admin.master')
@section('title','Product Add')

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

<form method="post" action="{{ route('productsave') }}" enctype="multipart/form-data">
<section class="section">
  <div class="row">
    <div class="col-lg-4">

      <div class="card">
        <div class="card-body pt-3">


          <!-- General Form Elements -->
        
            @csrf
            <div class="row mb-3">


              {{-- <div class="col-sm-6 mb-3">
                        <img src="https://placehold.co/600x400" class="img-fluid">
                        <div class="d-flex justify-content-center mt-1">
                            <button type="button" class="btn btn-danger d-flex" ><i class="ri-delete-bin-5-line"></i></button>
                        </div>
                    </div> --}}
              {{-- <div class="col-sm-6 mb-3">
                        <img src="https://placehold.co/600x400" class="img-fluid">
                        <div class="d-flex justify-content-center mt-1">
                            <button type="button" class="btn btn-danger d-flex" ><i class="ri-delete-bin-5-line"></i></button>
                        </div>
                    </div> --}}



              <div class="col-sm-10 mb-3">
                <label for="formFile" class="form-label">Upload thumbnail</label>
                <input class="form-control" type="file" name="product_thumbnail[]" id="formFile" multiple>
              </div>


              {{-- <div class="col-sm-6 mb-3">
                        <img src="https://placehold.co/600x400" class="img-fluid">
                        <div class="d-flex justify-content-center mt-1">
                            <button type="button" class="btn btn-danger d-flex" ><i class="ri-delete-bin-5-line"></i></button>
                        </div>
                    </div> --}}
              {{-- <div class="col-sm-6 mb-3">
                        <img src="https://placehold.co/600x400" class="img-fluid">
                        <div class="d-flex justify-content-center mt-1">
                            <button type="button" class="btn btn-danger d-flex" ><i class="ri-delete-bin-5-line"></i></button>
                        </div>
                    </div> --}}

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


          <div class="form-check form-switch">
              <input class="form-check-input" name="hidefromfront" type="checkbox" id="flexSwitchCheckChecked" checked="">
              <label class="form-check-label" for="flexSwitchCheckChecked">Hide from front page</label>
          </div> 


          <div class="form-check form-switch">
            <input class="form-check-input" name="hidefromhome" type="checkbox" id="flexSwitchCheckChecked" checked="">
            <label class="form-check-label" for="flexSwitchCheckChecked">Hide from Home page</label>
        </div> 

            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckChecked" checked="">
              <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
            </div>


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
                        <input type="text" class="form-control" placeholder="Title" name="headingtitle" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Sub title" name="subheadingtitle" >
                      </div>
                    </div>
                  </div>

                  <div class="row">
              
                    <div class="col-md-12">
                      <div class="mb-3">
                        <textarea placeholder="Description" name="description" class="form-control"></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <select class="form-select" id="category_id" name="category_id" aria-label="Default select example">
                          <option selected="">Select Category</option>
                          @if(!empty($category))
                          @foreach($category as $cat)
                          <option value="{{$cat->id}}">{{$cat->category_name}}</option>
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
                        <input type="text" class="form-control" placeholder="Tags" name="tags">
                      </div>
                    </div>

                    {{-- <div class="col-md-12">
                                <div class="mb-3">
                                <label class="me-2">Color</label>
                                <input type="color" class="form-control form-control-color" name="" > 
                                </div>
                            </div> --}}


                            
                    <div class="col-md-12">
                      <div class="mb-3">
                      <label class="me-2">Select Colour</label>
                        <select class="form-control" name="color_filter">
                          <option value="">Select Colour </option>
                          <option value="1">Gold</option>
                          <option value="2">Rose Gold</option>
                          <option value="3">Silver</option>
                          <option value="4">Black Metal</option>
                          <option value="5">Copper</option>
                          <option value="6">Oxodised</option>
                          <option value="7">Multi Color</option>
                        </select>
                      </div>
                  </div>
                         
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
                        <input type="text" class="form-control" placeholder="Mrp" name="mrp">
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="me-2">Price</label>
                        <input type="text" class="form-control" placeholder="Price" name="price">
                      </div>
                    </div>

                  </div>


                  <div class="row">

                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="me-2">Quantity</label>
                        <input type="text" class="form-control" placeholder="Quantity" name="quantity">
                      </div>
                    </div>

                    <div class="col-md-6">
                                <div class="mb-3">
                                <label class="me-2">Colour Code</label>
                                <input type="text" class="form-control" placeholder="Colour Code" name="color_code" >
                                 
                                </div>
                            </div>


                    <div class="col-md-6">


                      <div class="">
                        <label class="me-2">Serial Number</label>
                      </div>

                      <div class="input-group mb-3">
                        <input type="text" class="form-control" name="serial_number" id="serial_number_value" placeholder="Serial Number" value="sn{{time()}}">
                        <span class="input-group-text" id="serial_number"><i class="ri-file-copy-line"></i></span>
                      </div>
                    </div>

                  </div>


                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  3. Other Description
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">



                  <div id="addotherdescContainer"></div>


                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black addotherdesc"><i class="bi bi-plus-lg"></i></button>

                    <!-- <button type="submit" class="btn btn-md mt-3 black"  >Save</button> -->

                  </div>



                </div>
              </div>
            </div>


            <div class="accordion-item">
              <h2 class="accordion-header" id="headingfour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapseThree">
                  4. Colour Varients
                </button>
              </h2>
              <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">


                  <div class="row">


                    <div class="col-md-6" id="newcolorvarientContainer">

                      <div class="d-flex mt-3">
                        <div class="mr-1">
                          <label>Paste Serial Number here </label>
                          <input type="text" name="color_varient[]" class="form-control">
                        </div>
                        <div class="mt-4 ms-1">
                          <button type="button" class="btn btn-danger remove-newcolorvarient"><i class="ri-delete-bin-5-line"></i></button>
                        </div>
                      </div>


                    </div>


                  </div>

                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black" id="newcolorvarient"><i class="bi bi-plus-lg"></i></button>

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



                  <div class="row colorvcontainer-item mt-2 p-2" style="border:1px solid #c1c1c1;">
                    <div class="col-md-4">
                      <label>Title</label>
                      <input type="text" name="color_title[]" class="form-control">
                    </div>

                    <div class="col-md-4">
                      <label>Color</label>
                      <input type="text" name="color_code[]" class="form-control">
                    </div>

                    <div class="col-md-2">
                      <button type="button" class="btn btn-danger mt-4 remove-colorvcontainer">
                        <i class="ri-delete-bin-5-line"></i>
                      </button>
                    </div>


                    <div class="col-md-6 mt-4">
                      <label>Thumbnail File</label>
                      <input type="file" name="color_thumbnail_img[]" class="form-control">
                    </div>

                    <div class="col-md-6 mt-4"></div>

                    <div class="col-md-6 mt-4">
                      <label>Original File</label>
                      <input type="file" name="color_original_img[]" class="form-control">
                    </div>
                    <div class="col-md-6 mt-4"></div>


                  </div>

                  <div id="colorvariantContainer"></div>

                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black addcolorvariants"><i class="bi bi-plus-lg"></i></button>

                    <button type="submit" class="btn btn-md mt-3 black">Save</button>

                  </div>


                </div>
              </div>
            </div> --}}


            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapseThree">
                  5. Bought Together
                </button>
              </h2>
              <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">



                  <div class="row">


                    <div class="col-md-6" id="boughtTogetherContainer">

                      <div class="d-flex mt-3">
                        <div class="mr-1">
                          <label>Paste Serial Number here </label>
                          <input type="text" name="bought_together[]" class="form-control">
                        </div>
                        <div class="mt-4 ms-1">
                          <button type="button" class="btn btn-danger remove-bought-together"><i class="ri-delete-bin-5-line"></i></button>
                        </div>
                      </div>


                    </div>


                  </div>

                  <div class="d-flex justify-content-between">

                    <button type="button" class="btn btn-md mt-3 black" id="addBoughtTogether"><i class="bi bi-plus-lg"></i></button>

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
                      <input type="text" name="size_other_title" class="form-control">
                    </div>
                  </div>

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
                        <input class="form-check-input" name="anti_tarnish_chain" type="checkbox" id="anti_tarnish_chain">
                        <label class="form-check-label" for="anti_tarnish_chain">
                          Anti Tarnish Chain (Charm Necklaces)
                        </label>
                      </div>

                      <div class="form-check">
                        <input class="form-check-input" name="anti_tarnish_hook" type="checkbox" id="anti_tarnish_hook">
                        <label class="form-check-label" for="anti_tarnish_hook">
                          Anti Tarnish Hook (Charm Earnings)
                        </label>
                      </div>


                      <div class="form-check">
                        <input class="form-check-input" name="is_custom_bracelet" type="checkbox" id="bracelet_customised">
                        <label class="form-check-label" for="bracelet_customised">
                          Bracelet can be customised
                        </label>
                      </div>

                      <input class="form-control bcustomised" name="bracelet_customised" type="file">

                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_how_to_wear" id="is_how_to_wear">
                        <label class="form-check-label" for="how_to_wear">
                          How to wear (Description)
                        </label>
                      </div>

                      
                      <div class="col-md-12 mb-2 how_to_wear">
                         <label>Title</label>
                      <input type="text" name="how_to_wear_title" class="form-control">
                      </div>

                      <input class="form-control how_to_wear" name="how_to_wear_file" type="file">

                      <div class="form-check">
                        <input class="form-check-input" name="is_charm_bracelet" type="checkbox" id="is_charm_bracelet">
                        <label class="form-check-label" for="is_charm_bracelet">
                          Is this a Charm Bracelet
                        </label>
                      </div>
                    
                      <div class="form-check">
                        <input class="form-check-input" name="is_regular_polish" type="checkbox" id="is_regular_polish">
                        <label class="form-check-label" for="is_regular_polish">
                          Is this a Regular Polish
                        </label>
                      </div>
                      
                      <div class="form-check">
                        <input class="form-check-input" name="is_stainless_steel" type="checkbox" id="is_stainless_steel">
                        <label class="form-check-label" for="is_stainless_steel">
                          Is this a Stainless Steel
                        </label>
                      </div>
                     
                      <div class="form-check">
                        <input class="form-check-input" name="is_high_quality" type="checkbox" id="is_high_quality">
                        <label class="form-check-label" for="is_high_quality">
                          Is this a High Quality
                        </label>
                      </div>

                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="delivery_time" id="delivery_time">
                        <label class="form-check-label" for="delivery_time">
                          Delivery Time
                        </label>
                      </div>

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
                      <input type="text" name="alpha_zo_main_title" class="form-control">
                    </div>
                  </div>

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
    $('#category_id').on('change', function() {
      var category_id = $(this).val();
      if (category_id) {
        $.ajax({
          url: "{{ url('getsubcategory') }}/" + category_id,
          type: "GET",
          dataType: "json",
          success: function(data) {
            console.log(data.subcategory);
            $('#subcategory_id').empty();
            $('#subcategory_id').append('<option value="">Select Subcategory</option>');
            $.each(data.subcategory, function(key, value) {
              $('#subcategory_id').append('<option value="' + value.id + '">' + value.category_name + '</option>');
            });
          }
        });
      } else {
        $('#subcategory_id').empty();
      }
    });

    
    $("#serial_number").click(function() {
    
      // Get the text field
      var copyText = document.getElementById("serial_number_value");

      // Select the text field
      copyText.select();
      copyText.setSelectionRange(0, 99999); // For mobile devices

      // Copy the text inside the text field
      navigator.clipboard.writeText(copyText.value);

      // Alert the copied text
      

        Swal.fire({
          title: "Copied Text",
          // text: "Copied the text",
          icon: "success"
        });
    });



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
                <input type="color" name="color_code[]" class="form-control" >
              </div>

              <div class="col-md-2">
              <button type="button" class="btn btn-danger mt-4 remove-colorvcontainer">
                <i class="ri-delete-bin-5-line"></i>
              </button>
              </div>


              <div class="col-md-6 mt-4">
                <label>Thumbnail File</label>
                <input type="file" name="color_thumbnail[]" class="form-control" >
              </div>

              <div class="col-md-6 mt-4"></div>
              
              <div class="col-md-6 mt-4">
                <label>Original File</label>
                <input type="file" name="color_img[]" class="form-control" >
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
        <div class="row zodiaalphjew-item mt-2">
            <div class="col-md-4">
                <label> Alphabet/ Zodiac</label>
                <input type="text" name="alphabet_title[]" class="form-control" >
            </div>
            <div class="col-md-3">
                <label>Quantity</label>
                <input type="number" name="alphabet_quantity[]" class="form-control" >
            </div>
            <div class="col-md-3">
                <label>Images</label>
                <input type="file" name="alphabet_image[]" class="form-control" >
            </div>
            <div class="col-md-1 mt-4 ms-1">
              <button type="button" class="btn btn-danger remove-zodiaalphjew">
                <i class="ri-delete-bin-5-line"></i>
              </button>
            </div>
        </div>`;


      $("#zodiaalphjewcontainer").append(newInput1);
    });

    // Remove input field
    $(document).on("click", ".remove-zodiaalphjew", function() {
      $(this).closest(".zodiaalphjew-item").remove();
    });


  });
</script>

@endsection