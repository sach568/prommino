<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Prominno</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
    }

    .sidebar {
      width: 250px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      height: 100vh;
      position: fixed;
      padding: 20px;
      color: white;
    }

    .logo {
      text-align: center;
      margin-bottom: 40px;
    }

    .logo h2 {
      font-size: 24px;
      margin-bottom: 5px;
    }

    .nav-links {
      list-style: none;
    }

    .nav-links li {
      margin-bottom: 10px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px 15px;
      border-radius: 5px;
      transition: background 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
      background: rgba(255, 255, 255, 0.2);
    }

    .main-content {
      margin-left: 250px;
      padding: 30px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .stats-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      border: none;
    }

    .card h3 {
      color: #666;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .card .number {
      font-size: 36px;
      font-weight: bold;
      color: #667eea;
    }

    .icon-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 15px;
    }

    .icon-circle.sellers {
      background: rgba(102, 126, 234, 0.1);
      color: #667eea;
    }

    .icon-circle.countries {
      background: rgba(118, 75, 162, 0.1);
      color: #764ba2;
    }

    .icon-circle.skills {
      background: rgba(52, 199, 89, 0.1);
      color: #34c759;
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <div class="logo">
      <h2>PROMINNO</h2>
      <p>Admin Portal</p>
    </div>
    <ul class="nav-links">
      <li><a href="{{ route('admin.dashboard') }}" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      </li>
      <li><a href="{{ route('admin.sellers') }}"><i class="bi bi-people me-2"></i>Sellers</a></li>
      <li><a href="{{ route('admin.countries') }}"><i class="bi bi-globe me-2"></i>Countries</a></li>
      <li><a href="{{ route('admin.skills') }}"><i class="bi bi-tools me-2"></i>Skills</a></li>
      <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a></li>
    </ul>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>
  </div>

  <div class="main-content">
    <div class="header">
      <h1>Admin Dashboard</h1>
      <div class="user-info">
        <span>Welcome, {{ auth()->user()->first_name ?? auth()->user()->name }}</span>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <div class="stats-cards">
      <div class="card">
        <div class="icon-circle sellers">
          <i class="bi bi-people fs-4"></i>
        </div>
        <h3>Total Sellers</h3>
        <div class="number">{{ $totalSellers ?? 0 }}</div>
      </div>
      <div class="card">
        <div class="icon-circle countries">
          <i class="bi bi-globe fs-4"></i>
        </div>
        <h3>Total Countries</h3>
        <div class="number">{{ $totalCountries ?? 0 }}</div>
      </div>
      <div class="card">
        <div class="icon-circle skills">
          <i class="bi bi-tools fs-4"></i>
        </div>
        <h3>Total Skills</h3>
        <div class="number">{{ $totalSkills ?? 0 }}</div>
      </div>
    </div>

    <div class="card">
      <h3>Quick Actions</h3>
      <div style="margin-top: 20px;">
        <a href="{{ route('admin.create-seller') }}" class="btn btn-primary me-2">
          <i class="bi bi-person-plus me-1"></i> Add New Seller
        </a>
        <a href="{{ route('admin.sellers') }}" class="btn btn-success">
          <i class="bi bi-list-ul me-1"></i> View All Sellers
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>