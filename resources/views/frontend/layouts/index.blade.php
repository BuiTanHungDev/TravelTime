<!DOCTYPE html>
<html lang="en">

<head>
    @include('frontend.layouts.head')
</head>

<body class="">

  <header id="header" class="header d-flex align-items-center fixed-top">
    @include('frontend.layouts.header')
  </header>

  <main class="main">

    @yield('content')

  </main>
  {{-- area footer --}}
  @include('frontend.layouts.footer')

  {{-- Script --}}

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  {{-- <div id="preloader"></div> --}}

  <!-- Vendor JS Files -->
 @include('frontend.layouts.scripts');

</body>

</html>