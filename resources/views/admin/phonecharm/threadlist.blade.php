
@extends('admin.master')
@section('title','Thread')

@section('content')



<div class="pagetitle">
  <h1>Thread List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Thread List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              

              @include('admin.phonecharm.navigation')

              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                  <div class="row">
                      <div class="col-md-12">
                          <a href="javascript::void(0)" class="btn btn-dark btn-md" onclick="aplhacharmfun()">Create New Thread</a>
                      </div>



                      <div class="col-md-12 mt-3 ">
                          
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                          <table id="product_list" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                            <thead>
                                                <tr>
                                              
                                                    <th data-ordering="false">
                                                    
                                                        <div class="form-check">
                                                            <input class="form-check-input fs-15" type="checkbox" id="checkAll" value="option">
                                                        </div>
                                                        SR No.
                                                    </th>
                                        
                                                    <th>Name</th>
                                                    <th>Order</th>
                                                    <th>Qty</th>
                                                    <th>Image</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                               
                                            </tbody>
                                        </table>
    
                          </div>


                  </div>

                </div>
              </div>

            </div>
          </div>


        </div>


  </div>
</section>




<!-- Modal -->
<div class="modal fade" id="addaplhacharm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addaplhacharm" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Add Thread</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('phonethreadsave') }}" enctype="multipart/form-data">
          @csrf
              <div class="mb-3">
                <input type="text" class="form-control name" placeholder="Name" name="name" required>
              </div>




              <div class="mb-3">
                    <label class="mb-3">Color picker</label>
                    <input type="color" class="form-control mb-3"  name="color_code" >
              </div>


    
              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Qty" name="qty" required>
              </div>
              
              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Sequence No" name="sequence_no" >
              </div>

              <div class="mb-3">
                <div class="imagePreview1" style="border: 1px solid #ccc; display: none; float: right; margin-bottom: 20px;"></div>
              </div>

              <div class="mb-3">
             
                
                <label>Image</label>
                <input type="file" class="form-control" id="imageInput1"   name="image" fdprocessedid="lbsda">
              </div>
            






               <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" name="status" type="checkbox" id="flexSwitchCheckChecked"   checked>
                  <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                </div>
              </div> 


              <div class=" text-center">
                  <button type="submit" class="btn btn-md btn-primary" >Submit</button>
              </div>
        </form>
      </div>
      
    </div>
  </div>
</div>



<!-- Modal -->
<div class="modal fade" id="editcat" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Edit Thread</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('phonethreadsave') }}" enctype="multipart/form-data">
          @csrf
              <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control name" placeholder="Name" name="name" >
                <input type="hidden" class="form-control" placeholder="id" name="id" >
              </div>


              

              <div class="mb-3">
                <label>Color picker</label>
                    <input type="color" class="form-control"  name="color_code" >
              </div>


    
              <div class="mb-3">
                <label>Qty</label>
                    <input type="number" class="form-control" placeholder="Qty" name="qty" required>
              </div>


              <div class="mb-3">
                <label>Sequence no</label>
                <input type="number" class="form-control" placeholder="Sequence No" name="sequence_no" >
          </div>

              
              <div class="mb-3">
                <div class="imagePreview2" style="border: 1px solid #ccc; display: none; float: right; margin-bottom: 20px;"></div>
              </div>


              <div class="mb-3">
                   <div id="imageappend"></div>  

                  
                      <label>Image</label>
                        <input type="file" class="form-control" id="imageInput2"  name="image" fdprocessedid="lbsda">
                    </div>


                    <div class="mb-3">
                      <div class="form-check form-switch">
                        <input class="form-check-input" name="status" type="checkbox" id="flexSwitchCheckChecked" {{ old('status') ? 'checked' : '' }}>
                        <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                      </div>
                    </div> 

              


              <div class=" text-center">
                  
                  <button type="submit"  class="btn btn-md btn-warning" ><i class="bi bi-pencil-square"></i></button>
                  

                  <button type="button" class="btn btn-md btn-dark" onclick="closemodel()" data-bs-dismiss="modal" ><i class="bi bi-x"></i></button>
              </div>
        </form>
      </div>
      
    </div>
  </div>
</div>

@endsection


@section('customscript')
    <script>

document.getElementById("imageInput1").addEventListener("change", function (event) {
    let file = event.target.files[0];

    if (file) {
      let reader = new FileReader();
      reader.onload = function (e) {
        let img = document.createElement("img");
        img.src = e.target.result;
        img.style.width = "200px";  // Set width when image loads
        img.style.height = "200px"; // Set height when image loads
        img.style.objectFit = "cover"; // Prevent stretching

        let previewDiv = document.querySelector(".imagePreview1");
        previewDiv.innerHTML = ""; // Clear previous image
        previewDiv.appendChild(img);

        // Apply width & height only when an image is selected
        previewDiv.style.width = "200px";
        previewDiv.style.height = "200px";
        previewDiv.style.display = "block"; // Show div
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById("imageInput2").addEventListener("change", function (event) {
    let file = event.target.files[0];

    if (file) {
      let reader = new FileReader();
      reader.onload = function (e) {
        let img = document.createElement("img");
        img.src = e.target.result;
        img.style.width = "200px";  // Set width when image loads
        img.style.height = "200px"; // Set height when image loads
        img.style.objectFit = "cover"; // Prevent stretching

        let previewDiv = document.querySelector(".imagePreview2");
        previewDiv.innerHTML = ""; // Clear previous image
        previewDiv.appendChild(img);

        // Apply width & height only when an image is selected
        previewDiv.style.width = "200px";
        previewDiv.style.height = "200px";
        previewDiv.style.display = "block"; // Show div
      };
      reader.readAsDataURL(file);
    }
  });
  
$(document).ready(function() {
            
            categorytable();


        });

        

        $(document).on('click', '#addCharmBtn', function() {
                var id = $('input[name=id]').val();
                var url = "{{ route('phonealphaaddproduct', ':id') }}";
                url = url.replace(':id', id);
                // console.log(url);
                $(this).attr('href', url);
            });


            function categorytable(status=""){
                var table =  $("#product_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getphonethreadlist') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                      { data: 'serial_no', name: 'serial_no' },
                        { data: 'name', name: 'name' },
                        { data: 'sequence_no', name: 'sequence_no' },
                        { data: 'qty', name: 'qty' },
                        { data: 'image', name: 'image' },
                     
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'action'  }
                    ],
                });


                
        }
            
            // Example dynamic JavaScript for the page
            $('#checkAllCategory').on('click', function() {
                $('.checkbox').prop('checked', this.checked);
            });
            
            $('.status').on('click', function() {
                
                var statusValue = $(this).attr('data-val');  // Get the data-val from the clicked element
              
                $('#ignorewords_list').DataTable().destroy();
                categorytable(statusValue);
            

            });

            // $(document).on('click', '#addCharmBtn', function() {
            //     var id = $('input[name=id]').val();
            //     var url = "{{ route('phonealphaaddproduct', ':id') }}";
            //     url = url.replace(':id', id);
            //     // console.log(url);
            //     $(this).attr('href', url);
            // });


            function aplhacharmfun() {
                  $('input[name="id"]').val('');
                  $('input[name="name"]').val('');
                  $('input[name="sequence_no"]').val('');
                  $('input[name="status"]').prop('checked', false);

                  $('#addaplhacharm').modal('show');
            }


            function editphonethread(id) {
              $.ajax({
                url: "{{ route('getphonethreaddata') }}",
                type: "GET",
                data: { id: id },
                success: function(response) {
                  // Populate the modal fields with the response data
                  $('input[name="id"]').val(response.id);
                  $('input[name="name"]').val(response.name);
                  $('input[name="qty"]').val(response.qty);
                  $('input[name="sequence_no"]').val(response.sequence_no);
                  $('input[name="color_code"]').val(response.color_code);
                  $('input[name="status"]').prop('checked', response.status);

                  
                  $image = "{{ asset('storage/app/public/uploads/charms/') }}"+"/"+response.image;

                  $('#imageappend').append('<img src="'+$image+'" width="100px" height="100px">');
                  // $('input[name="status"]').prop('checked', response.status);




                  $('#editcat').modal('show');
                }
              });
            }
            

            function deletedphone(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Thread?",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes'
                    }).then(function(result) {
                        if (result.value) {

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                                }
                            });

                            $.ajax({
                                url: `{{ route('deletephonethread') }}`,
                                type: 'POST',
                                data:{
                                id: items
                            },
                            //  dataType:'json',
                                beforeSend: function() {
                                    swal.fire({
                                        title: 'Please Wait..!',
                                        text: 'Is working..',
                                        onOpen: function() {
                                            swal.showLoading()
                                        }
                                    })
                                },
                                success: function(data) {
                                    swal.fire({
                                        // position: 'top-right',
                                        type: 'success',
                                        title: 'Thread list Deleted Successfully',
                                        // showConfirmButton: false,
                                        // timer: 5000
                                    
                                    });
                                },
                                complete: function() {
                                    swal.hideLoading();
                                    location.reload();
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    swal.hideLoading();
                                    swal.fire("!Opps ", "Something went wrong, try again later", "error");
                                }
                            });
                        }
                    });
            }


           
         
        
          
    </script>
@endsection


