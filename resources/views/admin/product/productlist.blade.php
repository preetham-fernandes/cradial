@extends('admin.master')
@section('title','Product')

@section('content')



<div class="pagetitle">
  <h1>Product List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Product List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
                    <div class="card">
                                <div class="card-header mb-4">
                                <div class="row">
                                        <div class="col-md-4">
                                            <label>Category</label>
                                            <select class="form-control" name="category_id" id="category_id">
                                                <option value="">Select Category</option>
                                                @if($category)
                                                    @foreach($category as $cat)
                                                        <option value="{{$cat->id}}">{{ $cat->category_name }}</option>
                                                    @endforeach
                                                @endif

                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                        <label>Sub Category</label>
                                            <select class="form-control" name="subcategory_id" id="subcategory_id">
                                                <option>Select Sub Category</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2">
                                            <button type="button" id="filterbutton" class="btn btn-warning mt-4">
                                                Filter
                                            </button>
                                        </div>

                                        <div class="col-md-2">
                                            <a href="{{ route('productadd') }}" class="btn btn-primary mt-4">
                                                Add Product
                                            </a>
                                        </div>

                                        
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="product_list" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                        <thead>
                                            <tr>
                                          
                                                <th data-ordering="false">
                                                
                                                   Product Images
                                                </th>
                                    
                                                <th>Product Title</th>
                                                <th>Status</th>
                                                <th>Price</th>
                                                <th>Qty</th>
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



            
            categorytable();


        });


        $('#filterbutton').click(function(){

            var catid=$('#category_id').val();
            var subcatid=$('#subcategory_id').val();

            $("#product_list").DataTable().destroy();
            categorytable(catid,subcatid);
        });

            function categorytable(catid="",subcatid=""){
                var table =  $("#product_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getproductlist') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        // d.selected_status = status;
                        d.catid = catid;
                        d.subcatid = subcatid;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                        { data: 'productimage', orderable: false, searchable: false, className: 'action' }, // Checkbox as first column
                        { data: 'producttitle', name: 'producttitle' },
                        { data: 'productstatus', name: 'productstatus' },
                        { data: 'productprice', name: 'productprice' },
                        { data: 'quantity', name: 'quantity' },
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
                            url: `{{ route('productstatuschange') }}`,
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
            
            
            function frontstatusChange(items,status) {
                swal.fire({
                    title: 'Are you sure?',
                    text: "Are you sure you want to Front Page Status Change?",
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
                            url: `{{ route('productfrontstatuschange') }}`,
                            type: 'POST',
                            data: {
                                id: items,
                                hidefromfront:status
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
                                    title: 'Hide from Front Status Changed Successfully',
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
           


            function deleted(items) {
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
                                url: `{{ route('deleteproduct') }}`,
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