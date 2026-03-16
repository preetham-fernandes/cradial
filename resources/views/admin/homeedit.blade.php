@extends('admin.master')
@section('title','Dashboard')

@section('content')



<div class="pagetitle">
  <h1>Home Edit</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Home Edit</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section ">
  <div class="row">

  <div class="col-lg-12">

          <div class="card">
            <div class="card-body mt-4">
              

              <!-- Default Accordion -->
              <div class="accordion" id="accordionExample">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                      1. Heading
                    </button>
                  </h2>
                  <div id="collapseOne" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        
                        <form method="post" action="{{ route('home-save',$homeedits->id) }}">
                          @csrf
                            <input type="text" class="form-control" placeholder="title" name="headingtitle" value="{{ $homeedits->headingtitle }}" >
                            
                            <!-- <div class="d-flex justify-content-around mt-3">
                                <div class="d-flex ">
                                <label class="me-2">color</label>
                                <input type="color" class="form-control form-control-color" name="" > 
                                </div>
                                <div class="d-flex ">
                                <label class="me-2">Font color</label>
                                <input type="color" class="form-control form-control-color" name="" > 
                                </div>
                            </div> -->

                            <div class="d-flex justify-content-center mt-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>

                    </div>
                  </div>
                </div>
                <!-- <div class="accordion-item">
                  <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                      2. Category Thumbnails
                    </button>
                  </h2>
                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        
                    <div class="d-flex">
                        <div class="categorybox me-3">
                            <img src="{{asset('')}}" >
                        </div>
                        <div class="categorybox me-3">
                            <img src="{{asset('')}}" >
                        </div>
                    </div>


                    </div>
                  </div>
                </div> -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed " type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                      2. The Slides (4 Slides)
                    </button>
                  </h2>
                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">

                        <form method="post" action="{{ route('homeslidebanner',$homeedits->id) }}" enctype="multipart/form-data">
                        @csrf
                            @php
                                $slides = json_decode($homeedits->home_slides, true) ?? [];
                            @endphp

                            @for ($i = 1; $i <= 4; $i++)
                                <div class="row mt-3">
                                    <div class="col-md-2">
                                        @if (!empty($slides["slides{$i}"]))
                                            <img src="{{ asset('storage/app/public/' . $slides["slides{$i}"]) }}" alt="Slide {{ $i }}" class="img-fluid">
                                        @else
                                            <img src="{{ asset('placeholder.jpg') }}" alt="No Image" class="img-fluid">
                                        @endif
                                        <input type="hidden" name="oldslides{{ $i }}" value="{{ $slides["slides{$i}"] ?? '' }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label>{{ $i }}. Upload Image / Gif</label>
                                        <input type="file" name="slides{{ $i }}" class="form-control">
                                    </div>

                                    <div class="col-md-4">
                                        <label>{{ $i }}. Paste Product Link</label>
                                        <input type="text" name="slideslink{{ $i }}" class="form-control" value="{{ $slides["slideslink{$i}"] ?? '' }}">
                                    </div>
                                </div>
                            @endfor

                            <button type="submit" class="btn btn-md mt-3 black">Save</button>
                          
                        </form>

                    </div>
                  </div>
                </div>


                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingfour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapseThree">
                      3. Necklace Varient Icons ( 4 Icons )
                    </button>
                  </h2>
                  <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                    
                    <form method="post" action="{{ route('necklacevarienticons',$homeedits->id) }}" enctype="multipart/form-data">
    @csrf
    @php
        $nvi = json_decode($homeedits->necklace_varient_icons, true) ?? [];
    @endphp

    @for ($i = 1; $i <= 4; $i++)
        <div class="row mt-3">
            <div class="col-md-2">
                @if (!empty($nvi["nvimage{$i}"]))
                    <img src="{{ asset('storage/app/public/' . $nvi["nvimage{$i}"]) }}" alt="Variant {{ $i }}" class="img-fluid">
                @else
                    <img src="{{ asset('placeholder.jpg') }}" alt="No Image" class="img-fluid">
                @endif
                <input type="hidden" name="oldnvi{{ $i }}" value="{{ $nvi["nvimage{$i}"] ?? '' }}">
            </div>

            <div class="col-md-4">
                <label>{{ $i }}. Upload Image / Gif</label>
                <input type="file" name="nvimage{{ $i }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label>{{ $i }}. Product Name</label>
                <input type="text" name="nvipname{{ $i }}" class="form-control" value="{{ $nvi["nvipname{$i}"] ?? '' }}">
            </div>

            <div class="col-md-3">
                <label>{{ $i }}. Paste Product Link</label>
                <input type="text" name="nvilink{{ $i }}" class="form-control" value="{{ $nvi["nvilink{$i}"] ?? '' }}">
            </div>
        </div>
    @endfor

    <button type="submit" class="btn btn-md mt-3 black">Save</button>
</form>

                    </div>
                  </div>
                </div>


                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapseThree">
                      4. HD Charm Braclet Banner
                    </button>
                  </h2>
                  <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">

                    <form method="post" action="{{ route('hdcharmsimagesave',$homeedits->id) }}" enctype="multipart/form-data">
                        @csrf
                        

                          <div class="row">
                            
                            @if(!empty($homeedits->hd_charms_braclet_banner))
                              <div class="col-md-2">
                                  
                                  <img src="{{ asset('storage/app/public/' . $homeedits->hd_charms_braclet_banner) }}" alt="Slide 1" class="img-fluid" >
                                  <input type="hidden" name="oldhd_charm_image" value="{{ $homeedits->hd_charms_braclet_banner }}" >
                              </div>

                            @endif

                            <div class="col-md-6">
                              <label>1. Upload Image / Gif </label>
                              <input type="file" name="hd_charm_image" class="form-control" >
                            </div>

                           
                          </div>



                          <button type="submit" class="btn btn-md mt-3 black"  >Save</button>
                          
                        </form>
                    </div>
                  </div>
                </div>


                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapseThree">
                      5. Beaded Bracelet Banner
                    </button>
                  </h2>
                  <div id="collapse6" class="accordion-collapse collapse " aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                    <form method="post" action="{{ route('bbbimagesave',$homeedits->id) }}" enctype="multipart/form-data">
                        @csrf
                        
                          <div class="row">

                            @if(!empty($homeedits->beaded_braclet_banner))
                            <div class="col-md-2">
                              <img src="{{ asset('storage/app/public/' . $homeedits->beaded_braclet_banner) }}" alt="Slide 1" class="img-fluid" >
                              <input type="hidden" name="oldbeaded_braclet_banner" value="{{ $homeedits->beaded_braclet_banner }}" >
                            </div>
                            @endif

                            <div class="col-md-6">
                              <label> Upload Image / Gif </label>
                              <input type="file" name="beaded_braclet_banner" class="form-control" >
                            </div>

                           
                          </div>



                          <button type="submit" class="btn btn-md mt-3 black"  >Save</button>
                          
                        </form>
                    </div>
                  </div>
                </div>


                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapseThree">
                      6. Four Way Banner
                    </button>
                  </h2>
                  <div id="collapse7" class="accordion-collapse collapse " aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                    <form method="post" action="{{ route('fourwaybannersave',$homeedits->id) }}" enctype="multipart/form-data">
                        @csrf
                        @php
                        $fwb = json_decode($homeedits->four_way_banner, true);
                        @endphp   


                          <div class="row">
                            <div class="col-md-6">
                              @if(!empty($fwb['fwb1']))
                              <img src="{{ asset('storage/app/public/' . $fwb['fwb1']) }}" style="width:100px;" ><br><br>

                              <input type="hidden" name="oldfwb1" class="form-control" value="{{ $fwb['fwb1'] }}" >
                              @endif



                              <label> Upload Image / Gif </label>
                              <input type="file" name="fwb1" class="form-control" >
                              <br><br>
                            </div>

                            <div class="col-md-6">
                            @if(!empty($fwb['fwb2']))
                              <img src="{{ asset('storage/app/public/' . $fwb['fwb2']) }}" style="width:100px;" ><br><br>
                              <input type="hidden" name="oldfwb2" class="form-control" value="{{ $fwb['fwb2'] }}" >
                              @endif
                              <label> Upload Image / Gif </label>
                              <input type="file" name="fwb2" class="form-control" >
                              <br><br>
                            </div>

                           
                          </div>
                          
                          <div class="row">
                            <div class="col-md-6">
                            @if(!empty($fwb['fwb3']))
                              <img src="{{ asset('storage/app/public/' . $fwb['fwb3']) }}" style="width:100px;" ><br><br>

                              <input type="hidden" name="oldfwb3" class="form-control" value="{{ $fwb['fwb3'] }}" >
                              @endif
                              <label> Upload Image / Gif </label>
                              <input type="file" name="fwb3" class="form-control" >
                              <br><br>
                            </div>

                            <div class="col-md-6">
                              @if(!empty($fwb['fwb4']))
                                <img src="{{ asset('storage/app/public/' . $fwb['fwb4']) }}" style="width:100px;" ><br><br>
                                <input type="hidden" name="oldfwb4" class="form-control" value="{{ $fwb['fwb4'] }}" >
                              @endif
                              <label> Upload Image / Gif </label>
                              <input type="file" name="fwb4" class="form-control" >
                              <br><br>
                            </div>

                           
                          </div>



                          <button type="submit" class="btn btn-md mt-3 black"  >Save</button>
                          
                        </form>
                    </div>
                  </div>
                </div>


                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapseThree">
                      7. About Founder Banner
                    </button>
                  </h2>
                  <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">

                    <form method="post" action="{{ route('aboutimagesave',$homeedits->id) }}" enctype="multipart/form-data">
                    @csrf
                          <div class="row">

                            @if(!empty($homeedits->about_founder_banner))
                            <div class="col-md-2">
                              <img src="{{ asset('storage/app/public/' . $homeedits->about_founder_banner) }}" alt="Slide 1" class="img-fluid" >
                              <input type="hidden" name="oldabout_founder_banner" value="{{ $homeedits->about_founder_banner }}" >
                            </div>
                            @endif

                            <div class="col-md-6">
                              <img src="" >
                              <label> About Founder Banner </label>
                              <input type="file" name="about_founder_banner" class="form-control" >
                            </div>

                           
                          </div>
                          
                      

                          <button type="submit" class="btn btn-md mt-3 black"  >Save</button>
                          
                        </form>
                    </div>
                  </div>
                </div>


                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapseThree">
                      8. Shop Via Insa
                    </button>
                  </h2>
                  <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                    
                    <form method="post" action="{{ route('shopviainstasave',$homeedits->id) }}" enctype="multipart/form-data">
                        @csrf
                        @php
                        $svib = json_decode($homeedits->shop_via_insta_banner, true);
                        @endphp   

                          <div class="row">
                            <div class="col-md-6">

                            @if(!empty($svib['svib1']))
                              <img src="{{ asset('storage/app/public/' . $svib['svib1']) }}" style="width:100px;" ><br><br>
                              <input type="hidden" name="oldsvib1" class="form-control" value="{{ $svib['svib1'] }}" >
                            @endif
                              <label> Upload Image / Gif </label>
                              <input type="file" name="svib1" class="form-control" >
                              <br><br>
                            </div>

                            <div class="col-md-6">
                            @if(!empty($svib['svib2']))
                              <img src="{{ asset('storage/app/public/' . $svib['svib2']) }}" style="width:100px;" ><br><br>
                              <input type="hidden" name="oldsvib2" class="form-control" value="{{ $svib['svib2'] }}" >
                            @endif
                              <label> Upload Image / Gif </label>
                              <input type="file" name="svib2" class="form-control" >
                              <br><br>
                            </div>

                           
                          </div>
                          
                          <div class="row">
                            <div class="col-md-6">
                            @if(!empty($svib['svib3']))

                              <img src="{{ asset('storage/app/public/' . $svib['svib3']) }}" style="width:100px;" ><br><br>
                              <input type="hidden" name="oldsvib3" class="form-control" value="{{ $svib['svib3'] }}" >
                            @endif

                              <label> Upload Image / Gif </label>
                              <input type="file" name="svib3" class="form-control" >
                              <br><br>
                            </div>

                            <div class="col-md-6">
                            @if(!empty($svib['svib4']))
                              <img src="{{ asset('storage/app/public/' . $svib['svib4']) }}" style="width:100px;" ><br><br>
                              <input type="hidden" name="oldsvib4" class="form-control" value="{{ $svib['svib4'] }}" >
                            @endif
                              <label> Upload Image / Gif </label>
                              <input type="file" name="svib4" class="form-control" >
                              <br><br>
                            </div>

                           
                          </div>



                          <button type="submit" class="btn btn-md mt-3 black"  >Save</button>
                          
                        </form>
                    </div>
                  </div>
                </div>


                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapseThree">
                      9. Ending Banner
                    </button>
                  </h2>
                  <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">

                    <form method="post" action="{{ route('endbannerimagesave',$homeedits->id) }}" enctype="multipart/form-data">
                    @csrf
                          <div class="row">

                            @if(!empty($homeedits->ending_banner))
                            <div class="col-md-2">
                              <img src="{{ asset('storage/app/public/' . $homeedits->ending_banner) }}" alt="Slide 1" class="img-fluid" >
                              <input type="hidden" name="oldending_banner" value="{{ $homeedits->ending_banner }}" >
                            </div>
                            @endif

                            <div class="col-md-6">
                              <img src="" >
                              <label> Upload Image / Gif </label>
                              <input type="file" name="ending_banner" class="form-control" >
                            </div>
                           
                          </div>
                          
                        

                          <button type="submit" class="btn btn-md mt-3 black"  >Save</button>
                          
                        </form>
                    </div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapseThree">
                      10. Side Panel Icons
                    </button>
                  </h2>
                  <div id="collapse11" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                    <div class="accordion-body">

                    <form method="post" action="{{ route('sidepanelbannersave', $homeedits->id) }}" enctype="multipart/form-data">
                      @csrf
                      @php
                          $spb = json_decode($homeedits->side_panel_banner, true) ?? [];
                      @endphp 

                      <div class="row">
                          @for ($i = 1; $i <= 6; $i++)
                              <div class="col-md-6">
                                  @if(!empty($spb["spb$i"]))
                                      <img src="{{ asset('storage/app/public/' . $spb["spb$i"]) }}" style="width:100px;"><br><br>
                                      <input type="hidden" name="oldspb{{ $i }}" class="form-control" value="{{ $spb["spb$i"] }}">
                                  @endif

                                  <label>Upload Image / Gif</label>
                                  <input type="file" name="spb{{ $i }}" class="form-control">
                                  <br>

                                  <input type="text" name="sptitle{{ $i }}" class="form-control"
                                        value="{{ $spb["sptitle$i"] ?? '' }}" placeholder="Title">
                                  <br>

                                  <input type="text" name="spblink{{ $i }}" class="form-control"
                                        value="{{ $spb["spblink$i"] ?? '' }}" placeholder="Paste Link">
                                  <br><br>
                              </div>
                          @endfor
                      </div>

                      <button type="submit" class="btn btn-md mt-3 black">Save</button>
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
  document.addEventListener('DOMContentLoaded', function () {
  const accordionItems = document.querySelectorAll('.accordion-collapse');

  // Load state from localStorage
  accordionItems.forEach((item) => {
    const id = item.getAttribute('id');
    if (localStorage.getItem(id) === 'true') {
      item.classList.add('show'); // Keep it open
    }
  });

  // Add event listener to each collapse element
  accordionItems.forEach((item) => {
    item.addEventListener('shown.bs.collapse', () => {
      const id = item.getAttribute('id');
      localStorage.setItem(id, 'true'); // Store state as open
    });

    item.addEventListener('hidden.bs.collapse', () => {
      const id = item.getAttribute('id');
      localStorage.setItem(id, 'false'); // Store state as closed
    });
  });
});

</script>

@endsection