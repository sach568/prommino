<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product - Prominno</title>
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

    .form-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      max-width: 900px;
    }

    .brand-section {
      border: 1px solid #ddd;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      background: #f9f9f9;
    }

    .remove-brand {
      cursor: pointer;
    }

    .required:after {
      content: " *";
      color: red;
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
      <li><a href="{{ route('seller.add-product') }}" class="active"><i class="bi bi-plus-circle me-2"></i>Add
          Product</a></li>
      <li><a href="{{ route('seller.products') }}"><i class="bi bi-box me-2"></i>My Products</a></li>
      <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
            class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
    </ul>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>
  </div>

  <div class="main-content">
    <div class="header">
      <h1>Add New Product</h1>
      <a href="{{ route('seller.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
      </a>
    </div>

    <div class="form-container">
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

      <form method="POST" action="{{ route('seller.add-product.post') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
          <h4><i class="bi bi-box me-2"></i> Product Information</h4>
          <hr>
          <div class="mb-3">
            <label class="form-label required">Product Name</label>
            <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror"
              value="{{ old('product_name') }}" required>
            @error('product_name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Product Description</label>
            <textarea name="product_description" class="form-control @error('product_description') is-invalid @enderror"
              rows="3">{{ old('product_description') }}</textarea>
            @error('product_description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="mb-4">
          <h4><i class="bi bi-tags me-2"></i> Brands</h4>
          <p class="text-muted">Add at least one brand for this product</p>
          <hr>
        </div>

        <div id="brands-container">
          @php
            $oldBrands = old('brands', []);
            $brandIndex = 0;
          @endphp

          @if(count($oldBrands) > 0)
            @foreach($oldBrands as $index => $brand)
              <div class="brand-section" id="brand-section-{{ $index }}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6><i class="bi bi-tag me-1"></i> Brand #{{ $index + 1 }}</h6>
                  @if($index > 0)
                    <button type="button" class="btn btn-sm btn-outline-danger remove-brand" data-index="{{ $index }}">
                      <i class="bi bi-trash"></i> Remove
                    </button>
                  @endif
                </div>
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label class="form-label required">Brand Name</label>
                    <input type="text" name="brands[{{ $index }}][brand_name]"
                      class="form-control @error('brands.' . $index . '.brand_name') is-invalid @enderror"
                      value="{{ $brand['brand_name'] ?? '' }}" required>
                    @error('brands.' . $index . '.brand_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Detail</label>
                    <input type="text" name="brands[{{ $index }}][detail]"
                      class="form-control @error('brands.' . $index . '.detail') is-invalid @enderror"
                      value="{{ $brand['detail'] ?? '' }}">
                    @error('brands.' . $index . '.detail')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label required">Price</label>
                    <div class="input-group">
                      <span class="input-group-text">₹</span>
                      <input type="number" name="brands[{{ $index }}][price]"
                        class="form-control @error('brands.' . $index . '.price') is-invalid @enderror"
                        value="{{ $brand['price'] ?? '' }}" step="0.01" min="0" required>
                    </div>
                    @error('brands.' . $index . '.price')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12 mb-3">
                    <label class="form-label">Brand Image</label>
                    <input type="file" name="brands[{{ $index }}][image]"
                      class="form-control @error('brands.' . $index . '.image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Allowed: JPEG, PNG, JPG, GIF | Max: 2MB</small>
                    @error('brands.' . $index . '.image')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              @php $brandIndex = $index + 1; @endphp
            @endforeach
          @else
            <div class="brand-section" id="brand-section-0">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6><i class="bi bi-tag me-1"></i> Brand #1</h6>
              </div>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label required">Brand Name</label>
                  <input type="text" name="brands[0][brand_name]" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Detail</label>
                  <input type="text" name="brands[0][detail]" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label required">Price</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" name="brands[0][price]" class="form-control" step="0.01" min="0" required>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 mb-3">
                  <label class="form-label">Brand Image</label>
                  <input type="file" name="brands[0][image]" class="form-control" accept="image/*">
                  <small class="text-muted">Allowed: JPEG, PNG, JPG, GIF | Max: 2MB</small>
                </div>
              </div>
            </div>
          @endif
        </div>

        <button type="button" id="add-brand" class="btn btn-outline-primary mb-4">
          <i class="bi bi-plus-circle me-1"></i> Add Another Brand
        </button>

        <div class="d-flex justify-content-between">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle me-1"></i> Save Product
          </button>
          <a href="{{ route('seller.products') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle me-1"></i> Cancel
          </a>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      let brandCount = {{ $brandIndex }};

      document.getElementById('add-brand').addEventListener('click', function () {
        const container = document.getElementById('brands-container');
        const newBrand = document.createElement('div');
        newBrand.className = 'brand-section';
        newBrand.id = `brand-section-${brandCount}`;
        newBrand.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6><i class="bi bi-tag me-1"></i> Brand #${brandCount + 1}</h6>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-brand" data-index="${brandCount}">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Brand Name</label>
                            <input type="text" name="brands[${brandCount}][brand_name]" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Detail</label>
                            <input type="text" name="brands[${brandCount}][detail]" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Price</label>
  <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="brands[${brandCount}][price]" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Brand Image</label>
                            <input type="file" name="brands[${brandCount}][image]" class="form-control" accept="image/*">
                            <small class="text-muted">Allowed: JPEG, PNG, JPG, GIF | Max: 2MB</small>
                        </div>
                    </div>
                `;
                container.appendChild(newBrand);
                brandCount++;

                // Add event listener to remove button
                newBrand.querySelector('.remove-brand').addEventListener('click', function () {
                    const index = this.getAttribute('data-index');
                    document.getElementById(`brand-section-${index}`).remove();
                });
            });

            // Add event listeners to existing remove buttons
            document.querySelectorAll('.remove-brand').forEach(button => {
                button.addEventListener('click', function () {
                    const index = this.getAttribute('data-index');
                    document.getElementById(`brand-section-${index}`).remove();
                });
            });
        });
    </script>
</body>
</html>