 <!-- ===============>> Preloader start here <<================= -->
    <div class="preloader">
        <img src="{{ asset('assets/images/logo/favicon.png') }}" alt="Uevent">
    </div>
    <!-- ===============>> Preloader end here <<================= -->
   <!-- #region 
    
   -->



   <style>
    body {
      height: 2000px; /* for scroll */
      margin: 0;
      padding: 0;
    }

    /* Logo container */
    a.logo {
      position: fixed;
      top: 10px;
      left: 30px;
      width: 150px;
      height: 60px;
      z-index: 9999;
    }

    /* Common image style */
    .logo img {
      width: 140px;
      height: 50px;
      position: absolute;
      top: 0;
      left: 0;
      transition: opacity 0.6s ease;
      object-fit: contain;
      display: block;
    }

    /* Initially: first logo visible, second hidden */
    .logo img.logo1 {
      opacity: 1;
    }

    .logo img.logo2 {
      opacity: 0;
    }

    /* After scroll: show second logo */
    body.scrolled .logo img.logo1 {
      opacity: 0;
    }

    body.scrolled .logo img.logo2 {
      opacity: 1;
    }
  </style>


    <!-- ========== Multipage Header Section Starts Here========== -->
    <header class="header-section">
        <div class="header-bottom">
            <div class="container">
                <div class="header-wrapper">
                    <div class="logo">
                       <a href="#" class="logo">
    <img src="{{ asset('assets/images/logo/logo4.png') }}" alt="Logo 2" class="logo2">
    <img src="{{ asset('assets/images/logo/logo5.png') }}" alt="Logo 1" class="logo1">
  </a>


  <script>
    window.addEventListener('scroll', function () {
      const body = document.body;
      if (window.scrollY > 100) {
        body.classList.add('scrolled');
      } else {
        body.classList.remove('scrolled');
      }
    });
  </script>
                    </div>
                    <div class="menu-area">
                        <ul class="menu">
                            <li>
                                <a href="{{ url('/') }}">Home</a>
                               
                            </li>

                            <li>
                                <a href="#about">About</a>
                                <ul class="submenu">
                                    <li><a href="#">About</a></li>
                                    <li><a href="#">Speakers</a></li>
                                    <li><a href="#">Speaker Details</a></li>
                                    <li><a href="#">Event Schedule</a></li>
                                    <li><a href="#">Ticket Pricing</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#team">Blog</a>
                                <ul class="submenu">
                                    <li><a href="#">Blog</a></li>
                                    <li><a href="#">Blog Single</a></li>
                                </ul>
                            </li>
                            <!-- <li>
                                <a href="#faq">Pages</a>
                                <ul class="submenu">
                                    <li><a href="schedule.html">Schedule</a></li>
                                    <li><a href="pricing.html">Pricing</a></li>
                                    <li><a href="faq.html">FAQ</a></li>
                                    <li><a href="speaker.html">Speakers</a></li>
                                    <li><a href="speaker-single.html">Speaker single</a></li>
                                    <li><a href="signup.html">Sign Up</a></li>
                                    <li><a href="signin.html">Sign In</a></li>
                                    <li><a href="forgot-pass.html">Reset Password</a></li>
                                    <li><a href="coming-soon.html">Coming Soon</a></li>
                                    <li><a href="404.html">404 Page</a></li>
                                </ul>
                            </li> -->
                            <li>
                                <a href="">Contact</a>
                            </li>
                        </ul>
                        <div class="header-btn" style="height:40px;">
                            <a href="#" class="default-btn move-right">
                                <span>Find Your Spark <i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>

                        <!-- toggle icons -->
                        <div class="header-bar d-lg-none">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- ========== Multipage Header Section Ends Here========== -->
