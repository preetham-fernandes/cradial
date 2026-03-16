
@extends('admin.master')
@section('title','Chain')

@section('content')



<div class="pagetitle">
  <h1>Chain List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Chain List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              

              @include('admin.charm.navigation')

              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                  <div class="row">

                      <div class="col-md-12">
                            <!-- <h5>Add Chain</h5> -->
                          <a href="javascript::void(0)" class="btn btn-dark btn-md" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Add Chain</a>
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
                                    
                                                <th>Circle Image</th>
                                                <th>Chain</th>
                                              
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
        <h5 class="modal-title" id="staticBackdropLabel">Add Chain</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('chainsave') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                      <label>Title</label>
                        <input type="text" class="form-control" name="chain_name" fdprocessedid="lbsda" required>
                    </div>

                    <div class="mb-3">
                      <label>Chain Circle Image</label>
                        <input type="file" class="form-control" name="chain_circle_image" fdprocessedid="lbsda">
                    </div>
              
              
                    <div class="mb-3">
                      <label>Chain Png</label>
                        <input type="file" class="form-control" name="chain_png" fdprocessedid="lbsda">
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
<div class="modal fade" id="editchain" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Add Chain Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('chainsave') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label>Title</label>
              <input type="text" class="form-control " name="chain_name" fdprocessedid="lbsda" required>
              <input type="hidden" class="form-control " name="id" fdprocessedid="lbsda">
            </div>
            

            <div class="mb-3">
                <div id="chain_circle_image"></div>
                <label>Chain Circle Image</label>
                <input type="file" class="form-control" name="chain_circle_image" fdprocessedid="lbsda">
            </div>
        
        
            <div class="mb-3">
            <div id="chain_png"></div>
                <label>Chain Png</label>
                <input type="file" class="form-control" name="chain_png" fdprocessedid="lbsda">
            </div>

              

              <!-- <div class="mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" name="status" type="checkbox" id="flexSwitchCheckChecked" checked="">
                    <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                  </div>
              </div> -->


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
            
            categorytable();


        });

            function categorytable(status=""){
                var table =  $("#product_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getcharmbraceletchainlist') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                      // { data: 'id', name: 'id', orderable: false, searchable: false, className: 'action' }, // SR No. as first column
                        { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'action'  }, // Checkbox as first column
                        // { data: 'id', name: 'id' },
                        { data: 'chain_circle_image', name: 'chain_circle_image' },
                        { data: 'chain_name', name: 'chain_name' },
                     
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


            function editchain(id) {

              $('#chain_circle_image').empty();
              $('#chain_png').empty();

              $.ajax({
                url: "{{ route('getcharmbraceletchain') }}",
                type: "GET",
                data: { id: id },
                success: function(response) {
                  // Populate the modal fields with the response data
                  $('input[name="id"]').val(response.id);
                  $('input[name="chain_name"]').val(response.chain_name);

                  $image = "{{ asset('storage/app/public/uploads/charms/') }}"+"/"+response.chain_circle_image;
                  $image2 = "{{ asset('storage/app/public/uploads/charms/') }}"+"/"+response.chain_png;

                  $('#chain_circle_image').append('<img src="'+$image+'" width="100px" height="100px">');
                  $('#chain_png').append('<img src="'+$image2+'" width="100px" height="100px">');
                  // $('input[name="status"]').prop('checked', response.status);

                  $('#editchain').modal('show');
                }
              });
            }
            

            function deletedcharmchain(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Charm Chain?",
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
                                url: `{{ route('deletecharmbraceletchain') }}`,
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
                                        title: 'Chain Deleted Successfully',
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


