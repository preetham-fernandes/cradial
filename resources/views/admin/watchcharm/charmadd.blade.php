
@extends('admin.master')
@section('title','Charms')

@section('content')



<div class="pagetitle">
  <h1>Charms Add</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Charms Add</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              

              @include('admin.watchcharm.navigation')

              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                  <div class="row">

                      <div class="col-md-12">
                            <h5>Add Charms to {{ isset($get_charm_category) ? $get_charm_category->category_name : 'Unknown Category' }}</h5>

                            <a href="javascript::void(0)" class="btn btn-dark btn-md" onclick="addcharm('{{ $get_charm_category->id }}')" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Add New Charm</a>
                            
                      </div>

                      <div class="col-md-12 mt-3 ">
                          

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
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Add Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"   aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post"  action="{{ route('watchcharmaddsave') }}" enctype="multipart/form-data">
                        @csrf 

              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Name" name="name" required>
                    <input type="hidden" class="form-control" id="charm_category_id" name="charm_category_id" >
                    
              </div>
              <div class="mb-3">
                    <input type="number" class="form-control" placeholder="Sequence no" name="sequence_no" >
              </div>
              
              <div class="mb-3">
                    <input type="number" class="form-control" placeholder="Qty" name="qty" required>
              </div>

              <div class="mb-3">
                      <label>Image</label>
                        <input type="file" class="form-control" name="image" fdprocessedid="lbsda">
                    </div>
                  


              <div class="text-center">
                  <button type="submit" class="btn btn-md btn-primary" >Submit</button>
                  <button type="button" class="btn btn-md btn-dark" data-bs-dismiss="modal" ><i class="bi bi-x"></i></button>
              </div>
        </form>
      </div>
      
    </div>
  </div>
</div>



<!-- Modal -->
<div class="modal fade" id="editcharmproduct" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('watchcharmaddsave') }}" enctype="multipart/form-data">
                        @csrf 

              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Name" name="name" required>
                    <input type="hidden" class="form-control" name="id" >
                    <input type="hidden" class="form-control" id="charm_category_id" name="charm_category_id" >
                    
              </div>
              <div class="mb-3">
                    <input type="number" class="form-control" placeholder="Sequence no" name="sequence_no" >
              </div>
              
              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Qty" name="qty" required>
              </div>

              <div class="mb-3">
                   <div id="imageappend"></div>  
                      <label>Image</label>
                        <input type="file" class="form-control" name="image" fdprocessedid="lbsda">
                    </div>


              <div class=" text-center">
                  <button type="submit" class="btn btn-md btn-warning" ><i class="bi bi-pencil-square"></i></button>
                  <button type="button" class="btn btn-md btn-dark" data-bs-dismiss="modal" ><i class="bi bi-x"></i></button>
              </div>
        </form>
      </div>
      
    </div>
  </div>
</div>

@endsection


@section('customscript')
    <script>

        
$(document).ready(function() {
            
  var url = window.location.href;
            var lastId = url.substring(url.lastIndexOf('/') + 1);

            // Call the categorytable function with the extracted ID
            categorytable(lastId);


        });

            function categorytable(lastId="",status=""){
                var table =  $("#product_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('watchcharmproductlist') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                        d.category_id = lastId;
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


            function addcharm(category_name){
                $('#charm_category_id').val(category_name);
            }

            function editcharmproduct(id){

              // alert('efe');

              $('#imageappend').empty();
              $.ajax({
                url: "{{ route('getwatchcharmproduct') }}",
                type: "GET",
                data: { id: id },
                success: function(response) {
                  // Populate the modal fields with the response data
                  $('input[name="id"]').val(response.id);
                  $('input[name="name"]').val(response.name);
                  $('input[name="sequence_no"]').val(response.sequence_no);
                  $('input[name="qty"]').val(response.qty);
                  $('input[name="charm_category_id"]').val(response.charm_category_id);
                  
                  
                  $image = "{{ asset('storage/app/public/uploads/charms/') }}"+"/"+response.image;

                  $('#imageappend').append('<img src="'+$image+'" width="100px" height="100px">');
                  // $('input[name="status"]').prop('checked', response.status);


                  // $('input[name="status"]').prop('checked', response.status);

                  $('#editcharmproduct').modal('show');
                }
              });
            }

            function deletedcharmproduct(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Product?",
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
                                url: `{{ route('deletewatchcharmproduct') }}`,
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
                                        title: 'Watch Deleted Successfully',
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


