@php
  $watchcharmlist="";
  $watchalphabetcategorylist="";
  $watchcharmlist="";
  $watchchainlist="";

  $firstSegment = Request::segment(1);

  if($firstSegment == "watchcharmlist" ||  $firstSegment == "watchcharmadd"){
    $watchcharmlist="active";

  }elseif($firstSegment == "watchalphabetcategorylist" || $firstSegment == "watchalphaaddproduct"){
    $watchalphabetcategorylist="active";

  }elseif($firstSegment == "watchchainlist"){
    $watchchainlist="active"; 

  }
  
@endphp

<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item" role="presentation">
    <a href="{{ route('watchcharmlist') }}" class="nav-link {{$watchcharmlist}} me-5">Charms</a>

  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('watchalphabetcategorylist') }}" class="nav-link {{$watchalphabetcategorylist}} me-5">Alphabet</a>
    
  </li>
  <!-- <li class="nav-item" role="presentation">
    <a href="{{ route('watchchainlist') }}" class="nav-link {{$watchchainlist}} me-5">Chain</a>
    
  </li> -->
 
</ul>


