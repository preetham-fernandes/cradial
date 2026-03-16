@php
  $alphabetlist="";
  $beadedalphabetcategorylist="";
  $beadedbraceletlist="";
  $beadedthumbnaillist="";

  $firstSegment = Request::segment(1);

  if($firstSegment == "beadedbraceletlist" ||  $firstSegment == "beadedbraceletsadd"){
    $beadedbraceletlist="active";

  }elseif($firstSegment == "beadedalphabetcategorylist" || $firstSegment == "beadedalphaaddproduct"){
    $beadedalphabetcategorylist="active";

  }elseif($firstSegment == "beadedthumbnaillist"){
    $beadedthumbnaillist="active"; 

  }
  
@endphp

<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item" role="presentation">
    <a href="{{ route('beadedbraceletlist') }}" class="nav-link {{$beadedbraceletlist}} me-5">Charms</a>

  </li>
  <li class="nav-item" role="presentation">
    <a href="{{ route('beadedalphabetcategorylist') }}" class="nav-link {{$beadedalphabetcategorylist}} me-5">Alphabet</a>
    
  </li>
  <!-- <li class="nav-item" role="presentation">
    <a href="{{ route('beadedthumbnaillist') }}" class="nav-link {{$beadedthumbnaillist}} me-5">Thumbnail</a>
    
  </li> -->
 
</ul>


