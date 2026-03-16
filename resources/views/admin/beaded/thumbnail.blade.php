
@extends('admin.master')
@section('title','Beaded Thumbnail')

@section('content')



<div class="pagetitle">
  <h1>Beaded Thumbnail List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Beaded Thumbnail List</li>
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

                    
                  <div class="col-md-6">


                        <form method="post" action="{{ route('charmthumbnailsave') }}" enctype="multipart/form-data">
                        @csrf 

                          @if(!empty($thumbnail_img))
                              @foreach($thumbnail_img as $img)
                                <div class="mb-3">
                                  <img src="{{ asset('storage/app/public/uploads/charms/'.$img->chain_bracelet_thumbnail) }}" style="width:150px;" class="img-fluid" alt="thumbnail{{ $loop->iteration }}">
                                    <label>Thumbnail {{ $loop->iteration }}</label>
                                    <br>
                                    <br>
                                    <input type="file" class="form-control" name="thumbnail[]" fdprocessedid="lbsda">
                                    <input type="hidden" class="form-control" name="id{{ $img->id }}" value="{{ $img->id }}" fdprocessedid="lbsda">
                                    <br>
                                    <br>
                                </div>
                                @endforeach
                          @endif
                          
                            


                          <div class="text-center">
                              <button type="submit" class="btn btn-md btn-primary" >Submit</button>
                              
                          </div>
                    </form>

                    
                  </div>
                  

                  </div>

                </div>
              </div>

            </div>
          </div>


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


           
         
        
          
    </script>
@endsection


