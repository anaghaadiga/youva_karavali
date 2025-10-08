
 <section id="site-banner" class="position-relative overflow-hidden">
    <!-- Overlay -->
    <div class="position-absolute w-100 h-100"></div>

    <!-- Image container -->
    <div class="banner-img-wrapper w-100 h-100 position-absolute top-0 start-0">
        <img src="{{ asset('images/banner-yk.jpg') }}" 
             class="banner-img w-100 h-100 img-fluid" 
             alt="Site Banner">
    </div>

    <!-- Banner content -->
    <div class="container banner-content position-relative text-center" style="z-index:2;">
        <div class="row justify-content-center py-4">
            <div class="col-lg-10">
                @hasSection('banner_cta')
                    <div class="mt-3">
                        @yield('banner_cta')
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
<style>
  #site-banner {
    position: relative;
    overflow: hidden;
    min-height: 370px; /* default height */
}

#site-banner .banner-img-wrapper {
    overflow: hidden;
}

#site-banner .banner-img {
    width: 100%;
    height: 100%;
    object-fit: cover;      /* ensures full crop like background-cover */
    object-position: center center;
    display: block;
}

/* Responsive heights */
@media (max-width: 350px) {
    #site-banner { min-height: 85px; }
}
@media (min-width: 351px) and (max-width: 389px) {
    #site-banner { min-height: 90px; }
}
@media (min-width: 390px) and (max-width: 575.98px) {
    #site-banner { min-height: 100px; }
}
@media (min-width: 576px) and (max-width: 767.98px) {
    #site-banner { min-height: 148px; }
}
@media (min-width: 768px) and (max-width: 991.98px) {
    #site-banner { min-height: 195px; }
}
@media (min-width: 992px) and (max-width: 1199.98px) {
    #site-banner { min-height: 245px; }
}
@media (min-width: 1200px) {
    #site-banner { min-height: 360px; }
}

/* Overlay */
#site-banner .banner-overlay {
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.2); /* optional dark overlay */
    position: absolute;
    z-index: 1;
}

</style>

  <header id="site-header">
    <!-- //top header -->
    <div class="container">
      <nav class="navbar navbar-expand-lg stroke px-0 py-lg-0">
        <!-- <h1><a class="navbar-brand" href="index.html">
            Dige<span class="sub-logo">b</span>iz</span>
          </a></h1> -->
           
        <!-- <a class="navbar-brand" href="#index.html">
            <img src="{{ asset('images/yk-logo.jpg') }}" alt="Youth Karavali" title="Your logo" style="height:80px;" />
        </a> -->
        <button class="navbar-toggler  collapsed bg-gradient" type="button" data-toggle="collapse"
          data-target="#navbarTogglerDemo02" aria-controls="#navbarTogglerDemo02" aria-expanded="false"
          aria-label="Toggle navigation">
          <span class="navbar-toggler-icon fa icon-expand fa-bars"></span>
          <span class="navbar-toggler-icon fa icon-close fa-times"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarTogglerDemo02" >
          <ul class="navbar-nav mx-lg-auto" >
            <li class="nav-item active">
              <a class="nav-link" href="{{ auth()->check() ? route('dashboard') : url('/') }}" style="font-weight: bold;font-size: 18px;">ಮುಖಪುಟ <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/#about') }}" style="font-weight: bold;font-size: 18px;">ಪತ್ರಿಕೆ ಕುರಿತು</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/register?type=online') }}"style="font-weight: bold;font-size: 18px;">ಇ-ಪತ್ರಿಕೆ</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/register?type=offline') }}" style="font-weight: bold;font-size: 18px;">ನೇರ ಪತ್ರಿಕೆ</a>
            </li>
            @guest
            <li class="nav-item dropdown">
              <a class="nav-link" href="{{ url('/register') }}" style="font-weight: bold;font-size: 18px;">ವಿದ್ಯಾರ್ಥಿ ನೋಂದಣಿ</a> 
            </li>
            @endguest
            <!-- <li class="nav-item">
              <a class="nav-link" href="{{ url('/buy-paper') }}">Offline Subs</a>
            </li> -->
           
            <!-- <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact</a>
            </li> -->
            
          </ul>
          <!--/right-btn-->
          <div class="top-righthny-buttton">
            @auth
              <div class="dropdown">
                <button class="btn btn-style btn-white dropdown-toggle" type="button" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{ Auth::user()->name }} <span class="fa fa-user ml-2" aria-hidden="true"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">

                    {{-- Profile link --}}
                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                        <i class="fas fa-id-card mr-2"></i> ಪ್ರೊಫೈಲ್
                    </a>

                    <div class="dropdown-divider"></div>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> ಲಾಗ್ಔಟ್
                        </button>
                    </form>
                </div>
            </div>

            @else
              <a class="btn btn-style btn-white mr-lg-5" href="{{ url('/login') }}">
                ಲಾಗಿನ್<span class="fa fa-long-arrow-right ml-3" aria-hidden="true"></span>
              </a>
            @endauth
          </div>
          <!--/right-btn-->
        </div>
        
      </nav>
    </div>
  </header>
