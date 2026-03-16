@extends('admin.master')
@section('title','Gift Box List')

@section('content')



<div class="pagetitle">
  <h1>Gift Box List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Gift Box List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              


              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                  <div class="row">

                      <div class="col-md-12">
                            <!-- <h5>Add Chain</h5> -->
                          <a href="{{ route('giftboxadd') }}" class="btn btn-dark btn-md">Add Gift Box</a>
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
                                                <th>Mrp</th>
                                                <th>Price</th>
                                                <th>Hide from Frontend</th>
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

        <form method="post" action="">
            
              <div class="mb-3">
                      <label>Chain Circle Image</label>
                        <input type="file" class="form-control" name="image" fdprocessedid="lbsda">
                    </div>
              
              
                    <div class="mb-3">
                      <label>Chain Png</label>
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
<div class="modal fade" id="editcat" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="">
              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Name" name="name" >
              </div>
              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Sequence no" name="sequence_no" >
              </div>

              <div class="mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" name="status" type="checkbox" id="flexSwitchCheckChecked" checked="">
                    <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                    </div>
              </div>


              <div class=" text-center">
                  <button type="submit" class="btn btn-md btn-primary" ><i class="bi bi-plus-lg"></i></button>
                  <button type="submit" class="btn btn-md btn-warning" ><i class="bi bi-pencil-square"></i></button>
                  <button type="submit" class="btn btn-md btn-danger" ><i class="bi bi-trash-fill"></i></button>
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
                    url: "{{ route('giftboxlistdata') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                        { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'action'  }, // Checkbox as first column
                        // { data: 'id', name: 'id' },
                        { data: 'giftbox_title', name: 'giftbox_title' },
                        { data: 'mrp', name: 'mrp' },
                        { data: 'final_price', name: 'final_price' },
                        { data: 'status', name: 'status' },
                    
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


           
            function deleted(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Gift?",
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
                                url: `{{ route('deletegiftbox') }}`,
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
                                        title: 'Gift box Deleted Successfully',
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

            
            function statusChange(items,status) {
                swal.fire({
                    title: 'Are you sure?',
                    text: "Are you sure you want to Change Status?",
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
                            url: `{{ route('statuschange') }}`,
                            type: 'POST',
                            data: {
                                id: items,
                                status:status
                            },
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
                                    type: 'success',
                                    title: 'Status Changed Successfully',
                                });
                                // Update the status label and checkbox based on the new status
                                var toggleSwitch = $('#toggleSwitch' + items);
                                var toggleLabel = toggleSwitch.next('label');
                                if (toggleSwitch.val() == 1) {
                                    toggleSwitch.val(2);
                                    toggleLabel.text('Inactive');
                                } else {
                                    toggleSwitch.val(1);
                                    toggleLabel.text('Active');
                                }
                            },
                            complete: function() {
                                swal.hideLoading();
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                swal.hideLoading();
                                swal.fire("Oops", "Something went wrong, try again later", "error");
                            }
                        });
                    }
                });
            }
          
    </script>
@endsection


