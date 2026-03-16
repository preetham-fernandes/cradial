@extends('admin.master')
@section('title','Category')


@section('customstyle')

<style>
    .accordion-item {
      cursor: move;
    }
    .list-group-item {
      cursor: move;
    }

   /* .accordion-header .accordion-button::after {
        display: none !important;
    } */

    .accordion-button::after {
    content: none;
  }

  /* Add custom ::before pseudo-element */
  .accordion-button::before {
    content: '\25BC'; /* Example: Down arrow */
    margin-right: 8px; /* Space between icon and text */
    font-size: 0.8em; /* Adjust size if needed */
    display: inline-block;
    transition: transform 0.3s ease; /* Smooth rotate */
  }

  /* Rotate icon when accordion is expanded */
 
  .accordion-button:not(.collapsed)::before {
    content: '\25B2'; /* Up arrow (▲) */
  }

    
  </style>

@endsection

@section('content')



<div class="pagetitle">
  <h1>Category List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Category List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


          
                    <div class="card">
                    <div class="card-header mb-4">
                                <div class="row">
                                        <div class="col-md-2">
                                            <a href="#!" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                                Add Category
                                            </a>
                                        </div>

                                        
                                    </div>
                                </div>
                                <div class="card-body">

                                
                                    <div class="container mt-5">
                                                <div class="sortable accordion" id="accordionExample">
                                                    @foreach ($categories as $category)
                                                    <div class="accordion-item" data-id="{{ $category->id }}">
                                                        <h2 class="accordion-header" id="heading{{ $category->id }}">
                                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $category->id }}" aria-expanded="true" aria-controls="collapse{{ $category->id }}">
                                                                <div class="d-flex w-100">
                                                                    <span>{{ $category->category_name }}</span>
                                                                    <div class="ms-auto">
                                                                        <a href="javascript:void(0)" onclick="appendidmodal({{ $category->id }});" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i></a>
                                                                        <a href="javascript:void(0)" onclick="editmodal({{$category->id}})" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                                                                        <a href="javascript:void(0)" onclick="deleted({{$category->id}})" class="btn btn-warning btn-sm"><i class="bi bi-trash-fill"></i></a>
                                                                    </div>
                                                                </div>
                                                            </button>
                                                        </h2>
                                                        <div id="collapse{{ $category->id }}" class="accordion-collapse collapse show" aria-labelledby="heading{{ $category->id }}" data-bs-parent="#accordionExample">
                                                            <div class="accordion-body">
                                                                <ul class="list-group sortable-inner">
                                                                    @foreach ($category->children as $child)
                                                                    <li class="list-group-item" data-id="{{ $child->id }}">
                                                                        <div class="d-flex w-100">
                                                                            <span>{{ $child->category_name }}</span>
                                                                            <div class="ms-auto">
                                                                                <!-- <a href="javascript:void(0)" onclick="appendidmodal({{ $child->id }});" data-bs-toggle="modal" data-bs-target="#staticBackdrop"  class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i></a> -->
                                                                                <a href="javascript:void(0)" onclick="editmodal({{$child->id}})" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                                                                                <a href="javascript:void(0)" onclick="deleted({{$child->id}})" class="btn btn-warning btn-sm"><i class="bi bi-trash-fill"></i></a>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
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
        <h5 class="modal-title" id="staticBackdropLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('addcategory') }}" enctype="multipart/form-data" >
          @csrf
                  <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Name" name="category_name" fdprocessedid="lbsda" required>
                        <input type="hidden" class="form-control" id="parent_id" name="parent_id">
                    </div>
                  <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Description" name="description" fdprocessedid="lbsda" required>
                    </div>

                    <div class="mb-3">
                      <label>Image</label>
                        <input type="file" class="form-control" name="cat_image" fdprocessedid="lbsda">
                    </div>
                  
                    <div class="mb-3">
                        <select class="form-select" name="status" aria-label="Default select example" fdprocessedid="yol6l5">
                            <option selected="">Select status</option>
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                            
                        </select>
                    </div>


                    <div class="mb-3 text-center">
                        <button type="submit" class="btn btn-sm btn-primary" >Submit</button>
                    </div>
        </form>
      </div>
      
    </div>
  </div>
</div>

<div class="modal fade" id="editcategory" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Edit Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('addcategory') }}" enctype="multipart/form-data" >
        @csrf
                    <div id="editcform"></div>
                    <div class="mb-3 text-center">
                        <button type="submit" class="btn btn-sm btn-primary" >Submit</button>
                    </div>
        </form>
      </div>
      
    </div>
  </div>
</div>

@endsection


@section('customscript')

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>


    <script>


        // document.addEventListener('DOMContentLoaded', function () {
        //   // Make the entire accordion sortable
        //   Sortable.create(document.querySelector('.accordion'), {
        //     animation: 150,
        //     handle: '.accordion-item', // Handle dragging by entire accordion-item
        //     onEnd: (evt) => {
        //       console.log(`Moved accordion item from index ${evt.oldIndex} to ${evt.newIndex}`);
        //     }
        //   });
      
        //   // Make each list-group inside accordion-items sortable
        //   document.querySelectorAll('.sortable-inner').forEach((list) => {
        //     Sortable.create(list, {
        //       group: 'inner-group', // Independent sorting within each accordion item
        //       animation: 150,
        //       onEnd: (evt) => {
        //         console.log(`Moved sub-item ${evt.item.textContent} within accordion-item`);
        //       }
        //     });
        //   });
        // });


        document.addEventListener('DOMContentLoaded', function () {
    const getNestedOrder = (container) => {
        return [...container.children].map((item) => {
            const childList = item.querySelector('.sortable-inner');
            return {
                id: item.dataset.id,
                children: childList ? getNestedOrder(childList) : [],
            };
        });
    };

    const updateOrder = (url, data) => {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(data),
        })
            .then((response) => response.json())
            .then((result) => {
                if (result.success) {
                    alert(result.message);
                }
            })
            .catch((error) => console.error('Error:', error));
    };

    // Main sortable container
    Sortable.create(document.querySelector('.accordion'), {
        animation: 150,
        handle: '.accordion-item',
        onEnd: function (evt) {
            const order = getNestedOrder(document.querySelector('.accordion'));
            updateOrder('reorder', { categories: order });
        },
    });

    // Sortable subcategories
    document.querySelectorAll('.sortable-inner').forEach((list) => {
        Sortable.create(list, {
            group: 'inner-group',
            animation: 150,
            onEnd: function () {
                const order = getNestedOrder(document.querySelector('.accordion'));
                updateOrder('reorder', { categories: order });
            },
        });
    });
});


        

        
$(document).ready(function() {
            
            categorytable();


        });

            function categorytable(status=""){
                var table =  $("#order_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getorderlist') }}", // Server-side URL
                    data: function (d) {
                        // Add custom filters to the request data
                        d.selected_status = status;
                    }
                },  // You can't use Laravel's blade syntax in JS, use route helper
                    columns: [
                        { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'action'  }, // Checkbox as first column
                        // { data: 'id', name: 'id' },
                        // { data: 'name', name: 'name' },

                        // { data: 'action', name: 'action', orderable: false, searchable: false, className: 'action'  }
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


            function appendidmodal(id){
                $('#parent_id').val(id);
            }
            function editmodal(id){
              // alert(id);
                // $('#parent_id').val(id);
                $('#editcform').empty("");
                $("#editcategory").modal('show');

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });


                $.ajax({
                  url: "{{ route('categoryfetchedit') }}", // Server-side URL
                    type: 'POST',              // Change to 'GET', 'PUT', or 'DELETE' if needed
                    data: {
                        id: id
                    },
                    success: function(response) {  
                      $('#editcform').append(response);
                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        console.error('Error:', error);
                        alert('An error occurred while processing your request.');
                    }
                });
                
            }
           

            function deleted(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Category?",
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
                                url: `{{ route('deletecategories') }}`,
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
                                        title: 'Categories Deleted Successfully',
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