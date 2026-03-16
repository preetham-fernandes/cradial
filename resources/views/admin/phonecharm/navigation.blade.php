@php
  $alphabetlist="";
  $phonealphabetcategorylist="";
  $phonecharmlist="";
  $threadlist="";

  $firstSegment = Request::segment(1);

  if($firstSegment == "phonecharmlist" ||  $firstSegment == "phonecharmadd"){
    $phonecharmlist="active";

  }elseif($firstSegment == "phonealphabetcategorylist" || $firstSegment == "phonealphaaddproduct"){
    $phonealphabetcategorylist="active";

  }elseif($firstSegment == "threadlist"){
    $threadlist="active"; 

  }
  
@endphp

<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item" role="presentation">
    <a href="{{ route('phonecharmlist') }}" class="nav-link {{$phonecharmlist}} me-5">Charms</a>

  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('phonealphabetcategorylist') }}" class="nav-link {{$phonealphabetcategorylist}} me-5">Alphabet</a>
    
  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('threadlist') }}" class="nav-link {{$threadlist}} me-5">Thread</a>
    
  </li>
 
</ul>


