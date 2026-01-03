<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sellers - Prominno</title>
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

    .table-container {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .table th {
      background-color: #667eea;
      color: white;
      border: none;
    }

    .badge {
      font-size: 0.8em;
      padding: 5px 10px;
      margin: 2px;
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
      <li><a href="{{ route('admin.sellers') }}" class="active"><i class="bi bi-people me-2"></i>Sellers</a></li>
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
      <h1>Manage Sellers</h1>
      <div>
        <a href="{{ route('admin.create-seller') }}" class="btn btn-primary">
          <i class="bi bi-person-plus me-1"></i> Add New Seller
        </a>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <div class="table-container">
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Mobile</th>
              <th>Country</th>
              <th>State</th>
              <th>Skills</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tbody>
            @forelse($sellers as $seller)
              <tr>
                <td>{{ $seller->id }}</td>
                <td>
                  <strong>{{ $seller->first_name }} {{ $seller->last_name }}</strong>
                </td>
                <td>{{ $seller->email }}</td>
                <td>{{ $seller->mobile_no }}</td>
                <td>
                  <span class="badge bg-info">{{ $seller->country->name ?? 'N/A' }}</span>
                </td>
                <td>
                  <span class="badge bg-secondary">{{ $seller->state->name ?? 'N/A' }}</span>
                </td>
                <td>
                  @php
                    $skillNames = [];
                    try {
                      $skillList = $seller->skillList();
                      $skillNames = $skillList->pluck('name')->toArray();
                    } catch (Exception $e) {
                      $skillNames = [];
                    }
                  @endphp
                  @if(count($skillNames) > 0)
                    @foreach(array_slice($skillNames, 0, 3) as $skill)
                      <span class="badge bg-light text-dark mb-1 d-block">{{ $skill }}</span>
                    @endforeach
                    @if(count($skillNames) > 3)
                      <span class="badge bg-light text-dark">+{{ count($skillNames) - 3 }} more</span>
                    @endif
                  @else
                    <span class="text-muted">No skills</span>
                  @endif
                </td>
                <td>{{ $seller->created_at->format('Y-m-d') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-4">
                  <i class="bi bi-people display-1 text-muted"></i>
                  <p class="mt-3">No sellers found</p>
                  <a href="{{ route('admin.create-seller') }}" class="btn btn-primary">Create First Seller</a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($sellers->hasPages())
        <div class="d-flex justify-content-center mt-4">
          {{ $sellers->links() }}
        </div>
      @endif
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const countrySelect = document.getElementById('country_id');
      const stateSelect = document.getElementById('state_id');

      countrySelect.addEventListener('change', function () {
        const countryId = this.value;

        if (countryId) {
          // ✅ FIXED: Use correct API endpoint
          fetch(`/api/utilities/states/${countryId}`)
            .then(response => {
              if (!response.ok) {
                throw new Error('Network response was not ok');
              }
              return response.json();
            })
            .then(data => {
              console.log('States data:', data); // Debug log
              stateSelect.innerHTML = '<option value="">Select State</option>';
              if (data.status && data.data && data.data.length > 0) {
                data.data.forEach(state => {
                  stateSelect.innerHTML += `<option value="${state.id}">${state.name}</option>`;
                });
              } else {
                stateSelect.innerHTML = '<option value="">No states found</option>';
              }
            })
            .catch(error => {
              console.error('Error:', error);
              stateSelect.innerHTML = '<option value="">Error loading states</option>';
            });
        } else {
          stateSelect.innerHTML = '<option value="">Select State</option>';
        }
      });

      // Load states if country is pre-selected
      @if(old('country_id'))
        countrySelect.dispatchEvent(new Event('change'));
        setTimeout(() => {
          stateSelect.value = "{{ old('state_id') }}";
        }, 500);
      @endif
    });
  </script>
</body>

</html>