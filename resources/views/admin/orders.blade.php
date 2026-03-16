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
                                                <span class="countorder1"></span>  New orders
                                            </button>
                                        </div>

                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-outline-primary w-100 p-3  getbtnvalue" onclick="getstatuscount(2)" value="2">
                                                <span class="countorder2"></span>  Packed
                                            </button>
                                        </div>

                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-outline-primary w-100 p-3  getbtnvalue" onclick="getstatuscount(3)" value="3">
                                                <span class="countorder3"></span>  Pickup
                                            </button>
                                        </div>

                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-outline-primary w-100 p-3  getbtnvalue" onclick="getstatuscount(4)" value="4">
                                                <span class="countorder4"></span>  Delivered
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-2 col-6">
                                            <button type="button" class="btn btn-primary textchangeorder w-100 p-3" onclick="movedata()" value="2">
                                                Move to Packed 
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
                                                        <input class="form-check-input fs-15" type="checkbox" id="checkAllCategory" value="option">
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
            getstatuscount(1);
            getstatuscount(2);
            getstatuscount(3);
            getstatuscount(4);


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
                
                // console.log(statusValue);
                $('#order_list').DataTable().destroy();
                categorytable(statusValue);

                if(statusValue == 1){
                    $('.textchangeorder').text('Move to Packed');
                    $('.textchangeorder').val('2');
                }else if(statusValue == 2){
                    $('.textchangeorder').text('Move to Pickup');
                    $('.textchangeorder').val('3');
                }else if(statusValue == 3){
                    $('.textchangeorder').text('Move to Delivered');
                    $('.textchangeorder').val('4');
                }

               
            

            });



            
            function movedata() {

                    var statusValue = $('.textchangeorder').val();  // Get the data-val from the clicked element
                    const selectedValues = [];
                    
                    $('input[type="checkbox"].custom-control-input:checked').each(function () {
                        selectedValues.push($(this).val());
                    });

                    if (selectedValues.length != 0) {
                        changeorderstatus(selectedValues,statusValue);
                    } else {
                    swal.fire("! Opps ", "Please check order", "error");
                    }
            }

            function changeorderstatus(orderids,statusValue){



                
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                });

                $.ajax({
                    url: "{{ route('orderstatuschanged') }}",
                    type: "POST",
                    data: { orderids: orderids,statusValue:statusValue },
                    success: function(response) {
                        
                        // console.log(response);
                        if(response.success == true){
                            swal.fire({
                                position: 'top-right',
                                type: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 3000
                            }).then(function() {
                                location.reload();
                            });
                        }else{
                            swal.fire("!Opps ", response.message, "error");
                        }
                    
                    }
                });
            }

            function getstatuscount(statusValue){

                // console.log(statusValue);
                
                // alert('efef');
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
                        if(statusValue == 1){
                            $('.countorder1').text(response.count);
                            $('.countorder1').text(response.count);
                        }else if(statusValue == 2){
                            $('.countorder2').text(response.count);
                        }else if(statusValue == 3){
                            $('.countorder3').text(response.count);
                        }else if(statusValue == 4){
                            $('.countorder4').text(response.count);
                        }
                    
                    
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