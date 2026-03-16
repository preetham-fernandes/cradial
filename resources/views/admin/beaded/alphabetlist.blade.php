
@extends('admin.master')
@section('title','Beaded Alphabet')

@section('content')



<div class="pagetitle">
  <h1>Beaded Alphabet List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Beaded Alphabet List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              

              @include('admin.beaded.navigation')

              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                  <div class="row">
                      <div class="col-md-12">
                          <a href="javascript::void(0)" class="btn btn-dark btn-md" onclick="aplhacharmfun()">Create New Category</a>
                      </div>



                      @if(!empty($phone_category))
                      @foreach($phone_category as $phonecategory)
                      <div class="col-md-3 mt-3 ">
                          <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-secondary"  onclick="charmfun('{{ $phonecategory->id }}')">{{ $phonecategory->category_name }}</button>
                          </div>
                      </div>
                      @endforeach
                      @endif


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
        <h5 class="modal-title" id="staticBackdropLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('beadedalphabetcatgeorysave') }}">
          @csrf
              <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Name" name="category_name" required>
              </div>
              <div class="mb-3">
                    <input type="number" class="form-control" placeholder="Sequence no" name="sequence_no" >
              </div>

              <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" name="status" type="checkbox" id="flexSwitchCheckChecked" {{ old('status') ? 'checked' : '' }}>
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
        <h5 class="modal-title" id="staticBackdropLabel">Edit Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form method="post" action="{{ route('beadedalphabetcatgeorysave') }}">
          @csrf
              <div class="mb-3">
                <input type="text" class="form-control category_name" placeholder="Name" name="category_name" required>
                <input type="hidden" class="form-control" placeholder="id" name="id" >
              </div>
              <div class="mb-3">
                <input type="text" class="form-control sequence_no" placeholder="Sequence no" name="sequence_no" >
              </div>

              <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input status" name="status" type="checkbox" id="flexSwitchCheckChecked" checked="">
                  <label class="form-check-label" for="flexSwitchCheckChecked">Status</label>
                </div>
              </div>
              


              <div class=" text-center">
                  <a id="addCharmBtn" class="btn btn-md btn-primary" ><i class="bi bi-plus-lg"></i></a>
                  <button type="submit"  class="btn btn-md btn-warning" ><i class="bi bi-pencil-square"></i></button>
                  

                  <button type="button" onclick="deleted($('input[name=id]').val())" class="btn btn-md btn-danger"><i class="bi bi-trash-fill"></i></button>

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

        
$(document).ready(function() {
            
            categorytable();


        });

        $(document).on('click', '#addCharmBtn', function() {
                var id = $('input[name=id]').val();
                var url = "{{ route('beadedalphaaddproduct', ':id') }}";
                url = url.replace(':id', id);
                // console.log(url);
                $(this).attr('href', url);
            });


            function categorytable(status=""){
                var table =  $("#product_list").DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "{{ route('getproductlist') }}", // Server-side URL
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
              
                $('#ignorewords_list').DataTable().destroy();
                categorytable(statusValue);
            

            });

            $(document).on('click', '#addCharmBtn', function() {
                var id = $('input[name=id]').val();
                var url = "{{ route('beadedalphaaddproduct', ':id') }}";
                url = url.replace(':id', id);
                // console.log(url);
                $(this).attr('href', url);
            });


            function aplhacharmfun() {
                  $('input[name="id"]').val('');
                  $('input[name="category_name"]').val('');
                  $('input[name="sequence_no"]').val('');
                  $('input[name="status"]').prop('checked', false);

                  $('#addaplhacharm').modal('show');
            }


            function charmfun(id) {
              $.ajax({
                url: "{{ route('getbeadedalphabetcategory') }}",
                type: "GET",
                data: { id: id },
                success: function(response) {
                  // Populate the modal fields with the response data
                  $('input[name="id"]').val(response.id);
                  $('input[name="category_name"]').val(response.category_name);
                  $('input[name="sequence_no"]').val(response.sequence_no);
                  $('input[name="status"]').prop('checked', response.status);

                  $('#editcat').modal('show');
                }
              });
            }
            

            function deleted(items) {
                    swal.fire({
                        title: 'Are you sure?',
                        text: "Are you sure you want to Delete Alphabet Category?",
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
                                url: `{{ route('deletebeadedalphabetcatgeory') }}`,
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
                                        title: 'Alphabet category Deleted Successfully',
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


