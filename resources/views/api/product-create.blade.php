<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product via API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Create New Product via API</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('api.products.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="Name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="Name" name="Name" required>
                            </div>

                            <div class="mb-3">
                                <label for="Description" class="form-label">Description</label>
                                <textarea class="form-control" id="Description" name="Description" rows="3"></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="Price" class="form-label">Price (Rp)</label>
                                    <input type="number" class="form-control" id="Price" name="Price" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="Stock" class="form-label">Stock (Liter)</label>
                                    <input type="number" class="form-control" id="Stock" name="Stock" min="0" required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('api.products.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Create Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>