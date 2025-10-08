<!doctype html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Youva Karavali')</title>
  <link href="//fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;600;700&display=swap"
        rel="stylesheet">
  <link rel="icon" type="image/jpg" href="{{ asset('images/yk-logo-final.jpg') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('css/style-starter.css') }}">
   <style>
     /* Ensure text appears white on gradient headers/blocks that use inline linear-gradient backgrounds */
     [style*="linear-gradient"] { color: #fff !important; }
     [style*="linear-gradient"] h1,
     [style*="linear-gradient"] h2,
     [style*="linear-gradient"] h3,
     [style*="linear-gradient"] h4,
     [style*="linear-gradient"] h5,
     [style*="linear-gradient"] h6,
     [style*="linear-gradient"] p,
     [style*="linear-gradient"] span,
     [style*="linear-gradient"] a,
     [style*="linear-gradient"] i,
     [style*="linear-gradient"] .badge { color: #fff !important; }
   </style>
</head>
<body>
  {{-- Header --}}
  @include('partials.header')

  {{-- Page Content --}}
    <!-- <main class="py-4"> -->
    <main class="">
      
        @yield('content')
    </main>

  {{-- Footer --}}
  @include('partials.footer')

  <!-- Template JavaScript -->
  <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
  <script src="{{ asset('js/theme-change.js') }}"></script>
  <script src="{{ asset('js/owl.carousel.js') }}"></script>
  <!-- script for tesimonials carousel slider -->
  <script>
    $(document).ready(function () {
      $("#owl-demo1").owlCarousel({
        loop: true,
        margin: 20,
            nav: false,
        responsiveClass: true,
            responsive: {
                0: {
                    items: 1,
            nav: false
                },
          1000: {
                    items: 2,
            nav: false,
            loop: false
          }
        }
      })
    })
  </script>
  <!-- //script for tesimonials carousel slider -->
  <!-- stats number counter-->
  <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
  <script src="{{ asset('js/jquery.countup.js') }}"></script>
  <script>
    $('.counter').countUp();
  </script>
  <!-- //stats number counter -->
  <!-- disable body scroll which navbar is in active -->
  <script>
    $(function () {
      $('.navbar-toggler').click(function () {
        $('body').toggleClass('noscroll');
      })
    });
  </script>
  <!-- disable body scroll which navbar is in active -->

  <!--/MENU-JS-->
  <script>
    $(window).on("scroll", function () {
      var scroll = $(window).scrollTop();

      if (scroll >= 80) {
        $("#site-header").addClass("nav-fixed");
      } else {
        $("#site-header").removeClass("nav-fixed");
        
      }
    });

    //Main navigation Active Class Add Remove
    $(".navbar-toggler").on("click", function () {
      $("header").toggleClass("active");
    });
    $(document).on("ready", function () {
      if ($(window).width() > 991) {
        $("header").removeClass("active");
      }
      $(window).on("resize", function () {
        if ($(window).width() > 991) {
          $("header").removeClass("active");
        }
      });
    });
  </script>
 

  <!--//MENU-JS-->
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>
