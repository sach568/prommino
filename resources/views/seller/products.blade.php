<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Products - Prominno</title>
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

    .badge {
      font-size: 0.8em;
      padding: 5px 10px;
    }

    .action-buttons {
      display: flex;
      gap: 5px;
    }

    .product-image {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 5px;
      margin-right: 10px;
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <div class="logo">
      <h2>PROMINNO</h2>
      <p>Seller Portal</p>
    </div>
    <ul class="nav-links">
      <li><a href="{{ route('seller.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
      <li><a href="{{ route('seller.add-product') }}"><i class="bi bi-plus-circle me-2"></i>Add Product</a></li>
      <li><a href="{{ route('seller.products') }}" class="active"><i class="bi bi-box me-2"></i>My Products</a></li>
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
      <h1>My Products</h1>
      <a href="{{ route('seller.add-product') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add New Product
      </a>
    </div>

    <div class="table-container">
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

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Product</th>
              <th>Description</th>
              <th>Brands</th>
              <th>Total Price</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($products as $product)
              <tr>
                <td>{{ $product->id }}</td>
                <td>
                  <div class="d-flex align-items-center">
                    @php
                      // FIX: Check if first brand exists and has image
                      $firstBrand = $product->brands->first();
                    @endphp
                    @if($firstBrand && $firstBrand->image)
                      <img src="{{ asset('storage/' . $firstBrand->image) }}" class="product-image"
                        alt="{{ $product->product_name }}">
                    @else
                      <div class="product-image bg-light d-flex align-items-center justify-content-center">
                        <i class="bi bi-box text-muted"></i>
                      </div>
                    @endif
                    <div>
                      <strong>{{ $product->product_name }}</strong>
                    </div>
                  </div>
                </td>
                <td>
                  @if($product->product_description)
                    {{ Str::limit($product->product_description, 50) }}
                  @else
                    <span class="text-muted">No description</span>
                  @endif
                </td>
                <td>
                  @foreach($product->brands->take(2) as $brand)
                    <span class="badge bg-info mb-1">{{ $brand->brand_name }}</span>
                  @endforeach
                  @if($product->brands->count() > 2)
                    <span class="badge bg-light text-dark">+{{ $product->brands->count() - 2 }} more</span>
                  @endif
                  <br>
                  <small class="text-muted">{{ $product->brands->count() }} brands</small>
                </td>
                <td>
                  <span class="badge bg-success">₹{{ number_format($product->brands->sum('price'), 2) }}</span>
                </td>
                <td>{{ $product->created_at->format('Y-m-d') }}</td>
                <td>
                  <div class="action-buttons">
                    <a href="/seller/product/{{ $product->id }}/pdf" class="btn btn-sm btn-info" target="_blank"
                      title="Generate PDF">
                      <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                    <form action="/seller/product/{{ $product->id }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Are you sure you want to delete this product?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-4">
                  <i class="bi bi-box display-1 text-muted"></i>
                  <p class="mt-3">No products found</p>
                  <a href="{{ route('seller.add-product') }}" class="btn btn-primary">Add Your First Product</a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($products->hasPages())
        <div class="d-flex justify-content-center mt-4">
          {{ $products->links() }}
        </div>
      @endif
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>