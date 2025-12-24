<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h4>API Error</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger">
                            <h5>{{ $message }}</h5>
                            @if(isset($error))
                                <hr>
                                <pre class="mt-3">{{ json_encode($error, JSON_PRETTY_PRINT) }}</pre>
                            @endif
                        </div>
                        <a href="{{ route('api.products.index') }}" class="btn btn-primary">
                            Back to Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>