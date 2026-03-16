<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <link rel="icon" href="{{ asset('userassets/images/') }}/favicon.ico">
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>@yield('title','SUPER ADMIN')</title>
            <meta name="description" content="@yield('descriptionmeta')"/>
    
        @include('includes.style')

        @yield('customstyle')

    </head>
    <body>

    
    @include('includes.header')

 
    @yield('content')

    

    @include('includes.footer')
  
    </body>

    @include('includes.script')
   
    @yield('customscript')
</html>