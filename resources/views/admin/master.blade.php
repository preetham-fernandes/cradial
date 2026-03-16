<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>@yield('title','SUPER ADMIN')</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <meta name="csrf-token" content="{{ csrf_token() }}" />
    


  @include('admin.includes.style')
  @yield('customstyle')


</head>

<body>


@include('admin.includes.header')

<main id="main" class="main">
   
@yield('content')

</main><!-- End #main -->

@include('admin.includes.script')

@yield('customscript')
  
 

</body>

</html>