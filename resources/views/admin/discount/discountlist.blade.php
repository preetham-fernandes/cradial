@extends('admin.master')
@section('title','Discount')

@section('content')



<div class="pagetitle">
  <h1>Discount List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Discount List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
                    <div class="card">
                                <div class="card-header mb-4">
                                <div class="row">
                                        <div class="col-md-2">
                                            <a href="{{ route('discountadd') }}" class="btn btn-primary">
                                                Add Discount
                                            </a>
                                        </div>

                                        
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="discount_list" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th data-ordering="false">
                                                    <div class="form-check">
                                                        <input class="form-check-input fs-15" type="checkbox" id="checkAll" value="1">
                                                    </div>
                                                    SR No.
                                                </th>
                                                <th>Code</th>
                                                <th>Discount Type</th>
                                                <th>Value</th>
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


        });

            function categorytable(status=""){
                var table =  $("#discount_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getdiscountdata') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                        { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'action'  }, // Checkbox as first column
                        // { data: 'id', name: 'id' },
                        { data: 'discount_code', name: 'discount_code' },
                        { data: 'discount_type', name: 'discount_type' },
                        { data: 'discount_value', name: 'discount_value' },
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
              
                $('#discount_list').DataTable().destroy();
                categorytable(statusValue);
            

            });

            
             function deleted(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Discount?",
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
                                url: `{{ route('deletediscount') }}`,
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
                                        title: 'Discount Deleted Successfully',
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