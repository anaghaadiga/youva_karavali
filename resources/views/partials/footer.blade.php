<!-- footer -->
<section class="w3l-footer-29-main">
  <div class="footer-29 py-5">
    <div class="container py-lg-3">
      <div class="row footer-top-29">
        <div class="col-lg-4 footer-list-29 footer-2 mt-lg-0 mt-md-5 mt-4 pr-lg-5">
          <div class="footer-logo mb-3">
            <h2>
              <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/yk-logo.jpg') }}" style="height:80px;">
              </a>
            </h2>
          </div>
          <!-- <p>Lorem ipsum viverra feugiat. Pellentesque libero ut justo,
            ultrices in ligula. Semper at tempufddfel. Pellentesque libero ut justo,
            ultrices in ligula.</p> -->
        </div>
        <div class="col-lg-8 footerw3l-right pl-lg-5">
          <div class="row no-gutters">
            <div class="col-lg-4 col-sm-6 footer-list-29 mt-lg-0 mt-md-5 mt-4">
              <h6 class="footer-title-29">Quick Links</h6>
              <ul>
                <li><a href="{{ url('/register?type=online') }}">ಇ-ಪೇಪರ್</a></li>
                <li><a href="{{ url('/register?type=offline') }}">ನೇರ ಪತ್ರಿಕೆಗಳು</a></li>
                <li><a href="{{ url('/register') }}">ವಿದ್ಯಾರ್ಥಿ ನೋಂದಣಿ</a></li>
                <li><a href="{{ route('contact.show') }}">Contact Us</a></li>
            
              </ul>
            </div>
            <div class="col-lg-4 col-sm-6 footer-list-29 mt-lg-0 mt-md-5 mt-4">
              <h6 class="footer-title-29">Our Location</h6>
              <p>Shop No. 2-107/2(33), Basement of "Sri Laxmi Arcade, Chanthar Village, Brahmavara, Udupi District, Karnataka - 576213</p>
            </div>
            <div class="col-lg-4 col-sm-6 footer-list-29 mt-lg-0 mt-md-5 mt-4">
              <h6 class="footer-title-29">Find us on social media</h6>
              <div class="main-social-footer-29 mt-2">
                <a href="#facebook" class="facebook"><span class="fa fa-facebook"></span></a>
                <a href="#twitter" class="twitter"><span class="fa fa-twitter"></span></a>
                <a href="#instagram" class="instagram"><span class="fa fa-instagram"></span></a>
              </div>
            </div>
          </div>
          <div class="row no-gutters mt-5">
            
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="w3l-copyright">
  <div class="container">
    <div class="bottom-copies text-center">
      <p class="copy-footer-29">© {{ date('Y') }} Yuva Karavali.
        
      </p>
    </div>
  </div>

  <!-- move top -->
  <button onclick="topFunction()" id="movetop" title="Go to top">&#10548;</button>
</section>
