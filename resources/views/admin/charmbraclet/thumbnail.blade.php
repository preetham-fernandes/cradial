
@extends('admin.master')
@section('title','High Quality Thumbnail')

@section('content')



<div class="pagetitle">
  <h1>High Quality Thumbnail List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">High Quality Thumbnail List</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

        <div class="col-lg-12">

          
        <div class="card">
            <div class="card-body pt-4">
              

              @include('admin.charmbraclet.navigation')

              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                  <div class="row">

                    
                    
                  <div class="col-md-6">


                  <form method="post" action="{{ route('hqcharmthumbnailsave') }}" enctype="multipart/form-data">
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

@endsection


