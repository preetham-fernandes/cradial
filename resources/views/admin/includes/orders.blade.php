@extends('admin.master')
@section('title','Orders')

@section('content')



<div class="pagetitle">
  <h1>Orders List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Orders List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
                    <div class="card">
                                <div class="card-header mb-4">
                                    <div class="row">
                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-outline-primary w-100 p-3 getbtnvalue" onclick="getstatuscount(1)" value="1">
                                                <span class="countorder"></span>  New orders
                                            </button>
                                        </div>

                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-outline-primary w-100 p-3  getbtnvalue" value="2">
                                                <span class="countorder"></span>  Packed
                                            </button>
                                        </div>

                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-outline-primary w-100 p-3  getbtnvalue" value="3">
                                                <span class="countorder"></span>  Pickup
                                            </button>
                                        </div>

                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-outline-primary w-100 p-3  getbtnvalue" value="4">
                                                <span class="countorder"></span>  Delivered
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="order_list" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                        <thead>
                                            <tr>
                                          
                                                <th data-ordering="false">
                                                
                                                    <div class="form-check">
                                                        <input class="form-check-input fs-15" type="checkbox" id="checkAll" value="option">
                                                    </div>
                                                    SR No.
                                                </th>
                                    
                                              

                                                <th>Order No</th>
                                                <th>Customer</th>
                                                <th>Items</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->


        </div>


  </div>
</section>

@endsection


@section('customscript')
    <script>

        
$(document).ready(function() {
            
            categorytable();
            getstatuscount("");


        });

            function categorytable(status=""){
                var table =  $("#order_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getordersdata') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                        { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'action'  }, // Checkbox as first column
                        // { data: 'id', name: 'id' },
                        { data: 'order_no', name: 'order_no' },
                        { data: 'user_id', name: 'user_id' },
                        { data: 'productitems', name: 'productitems' },
                        { data: 'status', name: 'status' },
                     
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'action'  }
                    ],
                });


               
        }
            
            // Example dynamic JavaScript for the page
            $('#checkAllCategory').on('click', function() {
                $('.checkbox').prop('checked', this.checked);
            });
            
            // $('.status').on('click', function() {
                
            //     var statusValue = $(this).attr('data-val');  // Get the data-val from the clicked element
              
            //     $('#order_list').DataTable().destroy();
            //     categorytable(statusValue);
            

            // });
            
            $('.getbtnvalue').on('click', function() {
                
                var statusValue = $(this).attr('value');  // Get the data-val from the clicked element
                
                console.log(statusValue);
                $('#order_list').DataTable().destroy();
                categorytable(statusValue);

               
            

            });

            function getstatuscount(statusValue){
                 $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                });

                $.ajax({
                    url: "{{ route('getcountorderstatus') }}",
                    type: "POST",
                    data: { selected_status: statusValue },
                    success: function(response) {
                    
                    // $('input[name="id"]').val(response.id);
                        // console.log(response.count);
                        
                    $(this).find('.countorder').text(response.count);
                    
                    }
                });
            }

             function deleted(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Order?",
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
                                url: `{{ route('deleteorder') }}`,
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
                                        title: 'Product Deleted Successfully',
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