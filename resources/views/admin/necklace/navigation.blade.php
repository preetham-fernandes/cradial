@php

  $newchainnecklacelist="";
  $thumnaillist="";
  $newcharmnecklacelist="";
  $charmneckthumbnaillist="";

  $firstSegment = Request::segment(1);

  if($firstSegment=="newchainnecklacelist"){
    $newchainnecklacelist="active";

  }elseif($firstSegment=="charmneckthumbnaillist"){
    $charmneckthumbnaillist="active"; 

  }elseif($firstSegment=="newcharmnecklacelist" || $firstSegment=="newcharmnecklaceadd"){
    $newcharmnecklacelist="active";

  }
  
@endphp

<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  
  <li class="nav-item" role="presentation">
    <a href="{{ route('newcharmnecklacelist') }}" class="nav-link {{$newcharmnecklacelist}}  me-5">Charms</a>
  </li>

  <li class="nav-item" role="presentation">
    <a href="{{ route('newchainnecklacelist') }}" class="nav-link {{$newchainnecklacelist}} me-5">Chain</a>
    
  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('charmneckthumbnaillist') }}" class="nav-link {{$charmneckthumbnaillist}} me-5">Thumbnail</a>
    
  </li>
</ul>


