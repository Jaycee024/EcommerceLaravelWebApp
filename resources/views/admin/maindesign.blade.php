<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Baby Products Marketplace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="admin/vendor/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="admin/vendor/font-awesome/css/font-awesome.min.css">
    <!-- Google fonts - Muli-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">
    <!-- Custom stylesheet-->
    <link rel="stylesheet" href="admin/css/style.default.css" id="theme-stylesheet">
    <link rel="stylesheet" href="admin/css/custom.css">
    <!-- Favicon-->
    <link rel="shortcut icon" href="admin/img/favicon.ico">

    <style>
      /* Add background color or image */
      body {
        background: url('admin/img/background.png') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Muli', sans-serif;
      }

      /* Optional overlay effect */
      .page-content {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 8px;
        padding: 20px;
      }
    </style>
  </head>
  <body>
    <!-- Header -->
    <!-- Header -->
<header class="header border-bottom">
  <nav class="navbar navbar-dark bg-dark py-1" style="min-height:40px;">
    <div class="container-fluid d-flex align-items-center justify-content-between">
      <a href="{{route('index')}}" class="navbar-brand mb-0" style="font-size:1rem;">
        <strong class="text-warning">Marketplace</strong>
      </a>
      <div class="d-flex align-items-center">
        <form method="POST" action="{{ route('logout') }}" class="mb-0">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-sm">
            <i class="fa fa-sign-out"></i> Log Out
          </button>
        </form>
      </div>
    </div>
  </nav>
</header>


    <div class="d-flex">
      <!-- Sidebar -->
      <!-- Sidebar -->
<nav id="sidebar" class="border-right p-3" style="min-width:250px; background: transparent;">
  <h5 class="text-dark mb-3">Main Menu</h5>
  <ul class="list-unstyled">
    <li>
      <a href="#categoryMenu" data-toggle="collapse" class="d-block py-2">
        <i class="fa fa-list"></i> Category
      </a>
      <ul id="categoryMenu" class="collapse list-unstyled pl-3">
        <li><a href="{{route('admin.addcategory')}}">➕ Add Category</a></li>
        <li><a href="{{route('admin.viewcategory')}}">📂 View Category</a></li>
      </ul>
    </li>
    <li>
      <a href="#productMenu" data-toggle="collapse" class="d-block py-2">
        <i class="fa fa-coffee"></i> Product
      </a>
      <ul id="productMenu" class="collapse list-unstyled pl-3">
        <li><a href="{{route('admin.addproduct')}}">➕ Add Product</a></li>
        <li><a href="{{route('admin.viewproduct')}}">📦 View Product</a></li>
        <li><a href="{{route('admin.view_orders')}}">🛒 View Orders</a></li>
      </ul>
    </li>
  </ul>
</nav>

      <!-- Page Content -->

        <!-- Yield Sections -->
        <section>
          @yield('dashboard')
          @yield('add_category')
          @yield('view_category')
          @yield('update_category')
          @yield('add_product')
          @yield('view_orders')
        </section>
      </div>
    </div>

    <!-- JavaScript -->
    <script src="admin/vendor/jquery/jquery.min.js"></script>
    <script src="admin/vendor/popper.js/umd/popper.min.js"></script>
    <script src="admin/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="admin/vendor/chart.js/Chart.min.js"></script>
    <script>
      // Example Chart.js setup
      var ctx = document.getElementById('salesChart').getContext('2d');
      var salesChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
          datasets: [{
            label: 'Sales',
            data: [12, 19, 3, 5, 2],
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2
          }]
        }
      });
    </script>
  </body>
</html>
