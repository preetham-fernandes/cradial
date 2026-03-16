
@extends('admin.master')
@section('title','Thumbnail')

@section('content')



<div class="pagetitle">
  <h1>Necklace Thumbnail List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Thumbnail List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              

              @include('admin.necklace.navigation')

              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                  <div class="row">

                    
                  <div class="col-md-6">


                        <form method="post" action="{{ route('charmneckthumbnailsave') }}" enctype="multipart/form-data">
                        @csrf 

                          @if(!empty($thumbnail_img))
                              @foreach($thumbnail_img as $img)
                                <div class="mb-3">
                                  <img src="{{ asset('storage/app/public/uploads/charms/'.$img->chain_necklace_thumbnail) }}" style="width:150px;" class="img-fluid" alt="thumbnail{{ $loop->iteration }}">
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
                        <input type="file" class="form-control" name="image" fdprocessedid="lbsda" required>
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
                    <input type="text" class="form-control" placeholder="Name" name="name" required>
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
    
@endsection


