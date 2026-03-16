@php
  
  $newcharmbraceletlist="";
  $hqchainthumnaillist="";
  $newchainbraceletlist="";

  $firstSegment = Request::segment(1);

  if($firstSegment=="newcharmbraceletlist" || $firstSegment=="hqcharmsadd" ){
    
    $newcharmbraceletlist="active";

  }else if($firstSegment=="newchainbraceletlist"){
    
    $newchainbraceletlist="active";

  }else if($firstSegment=="hqchainthumnaillist"){
    
    $hqchainthumnaillist="active";

  }

@endphp

<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item" role="presentation">
    
    
    <a href="{{ route('newcharmbraceletlist') }}" class="nav-link {{$newcharmbraceletlist}}  me-5">New Charms Bracelet</a>
  </li>
  
  <li class="nav-item" role="presentation">
    <a href="{{ route('newchainbraceletlist') }}" class="nav-link {{$newchainbraceletlist}} me-5">Chain</a>
  </li>

  <li class="nav-item" role="presentation">
    <a href="{{ route('hqchainthumnaillist') }}" class="nav-link {{$hqchainthumnaillist}} me-5">Thumbnail</a>
    
  </li>
</ul>


