@php
  $alphabetlist="";
  $chainlist="";
  $thumnaillist="";
  $charmslist="";

  $firstSegment = Request::segment(1);

  if($firstSegment=="alphabetlist" ||  $firstSegment=="alphabetadd"){
    $alphabetlist="active";

  }elseif($firstSegment=="chainlist"){
    $chainlist="active";

  }elseif($firstSegment=="thumbnaillist"){
    $thumnaillist="active"; 

  }elseif($firstSegment=="charmslist" || $firstSegment=="charmsadd"){
    $charmslist="active";
  

  }
  
@endphp

<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item" role="presentation">
    
    
    <a href="{{ route('charmslist') }}" class="nav-link {{$charmslist}}  me-5">Charms</a>
  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('alphabetlist') }}" class="nav-link {{$alphabetlist}} me-5">Alphabet</a>
    
  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('chainlist') }}" class="nav-link {{$chainlist}} me-5">Chain</a>
    
  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('thumbnaillist') }}" class="nav-link {{$thumnaillist}} me-5">Thumbnail</a>
    
  </li>
</ul>


