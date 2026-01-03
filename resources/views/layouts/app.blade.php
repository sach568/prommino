<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Prominno')</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    .sidebar {
      min-height: 100vh;
      background: #2c3e50;
      color: white;
    }

    .sidebar a {
      color: #ecf0f1;
      text-decoration: none;
      padding: 10px 15px;
      display: block;
    }

    .sidebar a:hover {
      background: #34495e;
      color: #fff;
    }

    .sidebar a.active {
      background: #3498db;
    }

    .main-content {
      padding: 20px;
    }

    .navbar-brand {
      font-weight: bold;
      color: #2c3e50 !important;
    }

    .form-check-input:checked {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand" href="{{ url('/') }}">
        <i class="bi bi-shop"></i> Prominno
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          @if(session('auth_token') || session()->has('auth_token'))
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i> {{ session('user_name', 'User') }}
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li>
                  <a class="dropdown-item" href="#"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                  </form>
                </li>
              </ul>
            </li>
          @endif
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      @if(session('user_role'))
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0">
          <div class="sidebar">
            <div class="p-3">
              <h5>Navigation</h5>
            </div>
            <ul class="nav flex-column">
              @if(session('user_role') == 'admin')
                <li class="nav-item">
                  <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('admin.sellers.index') }}">
                    <i class="bi bi-people"></i> Sellers
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('admin.countries') }}">
                    <i class="bi bi-globe"></i> Countries & States
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('admin.skills') }}">
                    <i class="bi bi-tools"></i> Skills
                  </a>
                </li>
              @elseif(session('user_role') == 'seller')
                <li class="nav-item">
                  <a href="{{ route('seller.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('seller.products.index') }}">
                    <i class="bi bi-box"></i> Products
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('seller.products.create') }}">
                    <i class="bi bi-plus-circle"></i> Add Product
                  </a>
                </li>
              @endif
            </ul>
          </div>
        </div>
      @endif

      <!-- Main Content -->
      <div class="@if(session('user_role')) col-md-9 col-lg-10 @else col-12 @endif main-content">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @yield('content')
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto-dismiss alerts after 5 seconds
    setTimeout(() => {
      document.querySelectorAll('.alert').forEach(alert => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
      });
    }, 5000);

    // Set auth token for all AJAX requests
    $(document).ajaxSend(function (event, xhr, settings) {
      const token = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');
      if (token) {
        xhr.setRequestHeader('Authorization', 'Bearer ' + token);
      }
    });
  </script>
  @yield('scripts')
</body>

</html>