<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Baby Products Marketplace</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="front_end/images/favicon.png" type="image/x-icon">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="front_end/css/bootstrap.css" />

  <!-- Owl Carousel -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="front_end/css/style.css" />
  <link rel="stylesheet" href="front_end/css/responsive.css" />
</head>

<body>
  <div class="hero_area">
    <!-- Header -->
    <header class="header_section bg-light shadow-sm">
      <nav class="navbar navbar-expand-lg custom_nav-container">
        <a class="navbar-brand" href="{{route('index')}}">
          <img src="front_end/images/OIP.webp" alt="OIP" style="height: 80px;">
          <span class="ml-2 font-weight-bold"></span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active"><a class="nav-link" href="{{route('index')}}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('viewallproducts')}}">Shop</a></li>
          </ul>

          <div class="user_option ml-3">
            @if(Auth::check())
              <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa fa-user"></i> Dashboard
              </a>
            @else
              <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
              <a href="{{ route('register') }}" class="btn btn-primary btn-sm ml-2">Sign Up</a>
            @endif
            <a href="{{route('cartproducts')}}" class="btn btn-warning btn-sm ml-3">
              🛒 Cart ({{ $count ?? 0 }})
            </a>
          </div>
        </div>
      </nav>
    </header>

    <!-- Hero Slider -->
    <section class="slider_section">
      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container-fluid">
              <div class="row align-items-center">
                <div class="col-md-6">
                  <div class="detail-box">
                    <h1 class="text-primary">Welcome to Baby Products Marketplace</h1>
                    <p class="lead">Discover safe, affordable, and quality products for your little ones. Shop with confidence and love.</p>
                    <a href="{{route('viewallproducts')}}" class="btn btn-lg btn-primary mt-3">Shop Now</a>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="img-box text-center">
                    <img src="front_end/images/layout.png" class="img-fluid w-100 rounded" alt="Baby Products">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Add more carousel items here -->
        </div>
      </div>
    </section>
  </div>

  <!-- Shop Section -->
  <section class="shop_section layout_padding">
    @yield('index')
    @yield('product_details')
    @yield('all_products')
    @yield('viewcart_products')
  </section>

  <!-- Scripts -->
  <script src="front_end/js/jquery-3.4.1.min.js"></script>
  <script src="front_end/js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="front_end/js/custom.js"></script>
</body>
</html>
