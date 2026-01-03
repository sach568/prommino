<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Countries - Prominno</title>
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
      margin-bottom: 30px;
    }

    .table-container {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .badge {
      font-size: 0.9em;
      padding: 6px 12px;
      margin: 2px;
    }

    .state-count {
      font-size: 0.8em;
      color: #666;
      margin-left: 5px;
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
      <li><a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
      <li><a href="{{ route('admin.sellers') }}"><i class="bi bi-people me-2"></i>Sellers</a></li>
      <li><a href="{{ route('admin.countries') }}" class="active"><i class="bi bi-globe me-2"></i>Countries</a></li>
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
      <h1>Countries & States</h1>
      <p class="text-muted">List of all countries and their states</p>
    </div>

    <div class="table-container">
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Country</th>
              <th>States</th>
              <th>Total States</th>
            </tr>
          </thead>
          <tbody>
            @forelse($countries as $country)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                  <div class="d-flex align-items-center">
                    <i class="bi bi-flag-fill me-2" style="color: #667eea; font-size: 1.2rem;"></i>
                    <div>
                      <strong>{{ $country->name }}</strong>
                      <div class="text-muted small">
                        Country ID: {{ $country->id }}
                      </div>
                    </div>
                  </div>
                </td>
                <td>
                  @if($country->states->count() > 0)
                    <div class="d-flex flex-wrap">
                      @foreach($country->states as $state)
                        <span class="badge bg-primary mb-1 me-1">
                          {{ $state->name }}
                          <small class="state-count">(ID: {{ $state->id }})</small>
                        </span>
                      @endforeach
                    </div>
                  @else
                    <span class="text-muted">No states available</span>
                  @endif
                </td>
                <td>
                  <span class="badge bg-success rounded-pill">
                    {{ $country->states->count() }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-4">
                  <i class="bi bi-globe display-1 text-muted"></i>
                  <p class="mt-3">No countries found</p>
                  <p class="text-danger">Please run database seeder to load countries and states.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>