<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Pertamina 46</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --pertamina-red: #CC0000;
            --pertamina-blue: #0033A0;
            --pertamina-white: #FFFFFF;
            --pertamina-gold: #FFD700;
            --pertamina-dark: #1A1A1A;
            --pertamina-gray: #6C757D;
            --pertamina-light: #F8F9FA;
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--pertamina-white) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
        }
        
        .logo-img {
            height: 35px;
            width: auto;
        }
        
        .bg-pertamina {
            background: linear-gradient(135deg, var(--pertamina-red) 0%, var(--pertamina-blue) 100%) !important;
            padding: 0.6rem 0;
        }
        
        .btn-pertamina {
            background: linear-gradient(135deg, var(--pertamina-red) 0%, var(--pertamina-blue) 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
        }
        
        .btn-pertamina:hover {
            background: linear-gradient(135deg, #B30000 0%, #002A80 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(204, 0, 0, 0.3);
        }
        
        .text-pertamina-red {
            color: var(--pertamina-red) !important;
        }
        
        .text-pertamina-blue {
            color: var(--pertamina-blue) !important;
        }
        
        .bg-pertamina-light {
            background-color: var(--pertamina-light);
        }
        
        .product-card {
            transition: transform 0.3s ease;
            height: 100%;
            border: 1px solid #e9ecef;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 51, 160, 0.15);
            border-color: var(--pertamina-blue);
        }
        
        .product-image {
            height: 200px;
            object-fit: cover;
        }
        
        .price-tag {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--pertamina-red);
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--pertamina-white) !important;
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
        }
        
        .nav-link:hover, 
        .nav-link.active {
            color: var(--pertamina-gold) !important;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        
        .footer-pertamina {
            background: linear-gradient(135deg, var(--pertamina-dark) 0%, #2D2D2D 100%);
            border-top: 3px solid var(--pertamina-red);
            padding: 1.2rem 0;
        }
        
        .badge-pertamina {
            background-color: var(--pertamina-blue);
            color: white;
        }
        
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.1rem;
            }
            
            .logo-img {
                height: 30px;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-pertamina shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/pertamina-logo.png') }}" 
                     alt="Pertamina Logo" 
                     class="logo-img"
                     onerror="this.style.display='none'">
                <strong>PERTAMINA 46</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            🏠 Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            ⛽ Produk
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1 bg-pertamina-light py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-pertamina text-white mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">
                        <strong>PERTAMINA 46</strong> - Energi untuk Negeri
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        &copy; 2024 PT Pertamina (Persero). Kevin Aulia Reynaldi - 241011700446.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    
    @stack('scripts')
</body>
</html>