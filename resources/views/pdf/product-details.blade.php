<!DOCTYPE html>
<html>

<head>
  <title>Product Details - {{ $product->product_name }}</title>
  <style>
    @page {
      margin: 20px;
    }

    body {
      font-family: 'DejaVu Sans', Arial, sans-serif;
      font-size: 12px;
      line-height: 1.5;
      color: #333;
    }

    .header {
      text-align: center;
      margin-bottom: 30px;
      border-bottom: 2px solid #667eea;
      padding-bottom: 15px;
    }

    .header h1 {
      color: #667eea;
      font-size: 24px;
      margin-bottom: 5px;
    }

    .company-info {
      text-align: center;
      margin-bottom: 20px;
    }

    .company-info h2 {
      color: #333;
      font-size: 18px;
      margin: 0;
    }

    .product-info {
      margin-bottom: 30px;
      padding: 15px;
      background: #f9f9f9;
      border-radius: 5px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }

    .info-item {
      margin-bottom: 8px;
    }

    .info-label {
      font-weight: bold;
      color: #555;
    }

    .brand-table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      border: 1px solid #ddd;
    }

    .brand-table th {
      background-color: #667eea;
      color: white;
      padding: 12px;
      font-weight: bold;
    }

    .brand-table td {
      border: 1px solid #ddd;
      padding: 10px;
    }

    .total-price {
      text-align: right;
      font-size: 16px;
      font-weight: bold;
      margin-top: 25px;
      padding-top: 15px;
      border-top: 2px solid #667eea;
    }

    .footer {
      position: fixed;
      bottom: 0;
      text-align: center;
      color: #666;
      font-size: 10px;
      padding: 10px;
    }
  </style>
</head>

<body>
  <div class="company-info">
    <h2>Prominno - Product Details Report</h2>
    <p>Generated on: {{ date('F d, Y H:i:s') }}</p>
  </div>

  <div class="header">
    <h1>Product Information</h1>
  </div>

  <div class="product-info">
    <div class="info-grid">
      <div class="info-item">
        <span class="info-label">Product Name:</span>
        <span>{{ $product->product_name }}</span>
      </div>
      <div class="info-item">
        <span class="info-label">Seller:</span>
        <span>{{ $product->seller->first_name }} {{ $product->seller->last_name }}</span>
      </div>
      <div class="info-item">
        <span class="info-label">Seller Email:</span>
        <span>{{ $product->seller->email }}</span>
      </div>
      <div class="info-item">
        <span class="info-label">Created Date:</span>
        <span>{{ $product->created_at->format('F d, Y') }}</span>
      </div>
      <div class="info-item">
        <span class="info-label">Total Brands:</span>
        <span>{{ $product->brands->count() }}</span>
      </div>
    </div>
    @if($product->product_description)
      <div style="margin-top: 10px;">
        <span class="info-label">Description:</span>
        <span>{{ $product->product_description }}</span>
      </div>
    @endif
  </div>

  <div class="header">
    <h1>Brand Details</h1>
  </div>

  <table class="brand-table">
    <thead>
      <tr>
        <th>#</th>
        <th>Brand Name</th>
        <th>Details</th>
        <th>Price (₹)</th>
      </tr>
    </thead>
    <tbody>
      @foreach($product->brands as $index => $brand)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td><strong>{{ $brand->brand_name }}</strong></td>
          <td>{{ $brand->detail ?? 'No details provided' }}</td>
          <td>₹{{ number_format($brand->price, 2) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="total-price">
    <h3>Total Price: ₹{{ number_format($totalPrice, 2) }}</h3>
  </div>

  <div class="footer">
    <p>This is an automatically generated document from Prominno System</p>
  </div>
</body>

</html>