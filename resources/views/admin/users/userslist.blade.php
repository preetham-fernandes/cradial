@extends('admin.master')
@section('title','Users List')

@section('content')



<div class="pagetitle">
  <h1>Users List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Users List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
                    <div class="card">
                                <div class="card-header mb-4">
                                
                                </div>
                                <div class="card-body">
                                    <table id="user_list" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                        <thead>
                                            <tr>
                                          
                                                <th data-ordering="false">
                                                    <div class="form-check">
                                                        <input class="form-check-input fs-15" type="checkbox" id="checkAll" value="option">
                                                    </div>
                                                    SR No.
                                                </th>
                                    
                                                <th>First Name</th>
                                                <th>Last Name</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>status</th>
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
                var table =  $("#user_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getData') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                        // { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'action'  }, // Checkbox as first column

                        { 
            data: null, 
            name: 'checkbox', 
            orderable: false, 
            searchable: false, 
            render: (data, type, row, meta) => meta.row + 1 // Dynamically generate serial number
        },
                        { data: 'first_name', name: 'first_name' },
                        { data: 'last_name', name: 'last_name' },
                        { data: 'email', name: 'email' },
                        { data: 'mobile', name: 'mobile' },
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
              
                $('#order_list').DataTable().destroy();
                categorytable(statusValue);
            

            });



            function deleted(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete User?",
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
                                url: `{{ route('deleteuser') }}`,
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
                                        title: 'User Deleted Successfully',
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
                            url: `{{ route('userstatuschange') }}`,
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