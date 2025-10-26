<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suvidha NRI</title>

    <!-- ......Favicon....... -->
    <link rel="icon" href="{{asset('assets/img/favicon.png')}}" type="image/x-icon">

    <!-- .........CSS-Stylesheet.......... -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/Inter-font.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>

</head>
<body>
    @include('layouts.header')

    <main>

        @yield('content')

    </main>
    
    @include('layouts.footer')

    <!-- ............Javascripts............ -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{asset('assets/Javascript/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('assets/Javascript/slick.min.js')}}"></script>
    <script src="{{asset('assets/Javascript/javacript.js')}}"></script>

    @if(Session::has('success'))
        <script>
            Swal.fire({
                title: "Thankyou !",
                text: "{{ Session::get('success') }}",
                icon: "success"
            });
        </script>
    @endif

    @yield('customJS')
</body>
</html>