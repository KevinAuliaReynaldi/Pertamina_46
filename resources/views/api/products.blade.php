<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products from API - Pertamina 46</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Products from API</h1>
                
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Product List</h5>
                            <a href="{{ route('api.products.create') }}" class="btn btn-primary">
                                + Add New Product
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(count($products) > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $product)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $product['name'] }}</td>
                                                <td>{{ Str::limit($product['description'], 50) }}</td>
                                                <td>Rp {{ number_format($product['price'], 0, ',', '.') }}</td>
                                                <td>{{ number_format($product['stock'], 0, ',', '.') }} L</td>
                                                <td>
                                                    <a href="{{ route('api.products.show', $product['id']) }}" 
                                                       class="btn btn-sm btn-info">View</a>
                                                    <a href="{{ route('api.products.edit', $product['id']) }}" 
                                                       class="btn btn-sm btn-warning">Edit</a>
                                                    <form action="{{ route('api.products.destroy', $product['id']) }}" 
                                                          method="POST" style="display: inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Delete this product?')">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                No products found from API.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">API Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>API Base URL:</strong> {{ env('API_BASE_URL') }}</p>
                        <p><strong>API Key:</strong> {{ substr(env('API_KEY'), 0, 10) }}...</p>
                        <a href="{{ route('api.products.test') }}" class="btn btn-secondary">
                            Test API Connection
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>