@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <!-- Imagem do Produto -->
        <div class="col-lg-6">
            <div class="product-image-wrapper position-relative overflow-hidden rounded-3 shadow-sm" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                @if($product->image)
                    <img src="{{ asset('images/' . $product->image) }}" 
                         alt="{{ $product->nome }}" 
                         class="img-fluid w-100 product-image"
                         style="object-fit: contain; max-height: 500px;"
                         onerror="this.src='https://via.placeholder.com/600x500/e9ecef/6c757d?text=Software'">
                @else
                    <div class="h-100 d-flex flex-column align-items-center justify-content-center p-5">
                        <i class="fas fa-desktop fa-6x text-muted mb-3"></i>
                        <h3 class="text-muted">{{ $product->nome }}</h3>
                    </div>
                @endif
                
                <!-- Badge SO -->
                <div class="position-absolute top-0 start-0 m-3">
                    <span class="badge bg-dark text-white px-3 py-2">
                        <i class="fas fa-laptop me-1"></i> {{ Str::limit($product->SO, 20) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Informações do Produto -->
        <div class="col-lg-6">
            <div class="product-info p-4 bg-white rounded-3 shadow-sm">
                <!-- Nome do Produto -->
                <h1 class="fw-bold mb-2 display-5 text-dark">{{ $product->nome }}</h1>
                
                <!-- Fabricante -->
                <div class="mb-4">
                    <p class="text-muted mb-1 small">Fabricante</p>
                    <h2 class="h4 fw-semibold text-primary">
                        <i class="fas fa-building me-2"></i>{{ $product->fabricante }}
                    </h2>
                </div>
                
                <!-- Sistema Operacional -->
                <div class="mb-4">
                    <p class="text-muted mb-1 small">Sistema Operacional</p>
                    <div class="d-flex align-items-center">
                        @php
                            $sistemas = explode(',', $product->SO);
                        @endphp
                        @foreach($sistemas as $sistema)
                            @php
                                $sistema = trim($sistema);
                                $icon = '';
                                $color = '';
                                switch($sistema) {
                                    case str_contains($sistema, 'Windows'):
                                        $icon = 'fab fa-windows';
                                        $color = 'text-primary';
                                        break;
                                    case str_contains($sistema, 'macOS'):
                                        $icon = 'fab fa-apple';
                                        $color = 'text-dark';
                                        break;
                                    case str_contains($sistema, 'Linux'):
                                        $icon = 'fab fa-linux';
                                        $color = 'text-warning';
                                        break;
                                    case str_contains($sistema, 'Web'):
                                        $icon = 'fas fa-globe';
                                        $color = 'text-info';
                                        break;
                                    default:
                                        $icon = 'fas fa-desktop';
                                        $color = 'text-secondary';
                                }
                            @endphp
                            <span class="badge bg-light text-dark border me-2 px-3 py-2">
                                <i class="{{ $icon }} {{ $color }} me-1"></i> {{ $sistema }}
                            </span>
                        @endforeach
                    </div>
                </div>
                

                <!-- Preço -->
                <div class="mb-4">
                    @if($product->price == 0.00)
                        <div class="p-4 bg-success bg-opacity-10 border border-success rounded-3">
                            <p class="text-success mb-0 display-6 fw-bold">
                                <i class="fas fa-gift me-2"></i>GRATUITO
                            </p>
                            <p class="text-success small mb-0 mt-2">Software livre para download</p>
                        </div>
                    @else
                        <div class="p-4 bg-primary bg-opacity-10 border border-primary rounded-3">
                            <p class="text-primary display-4 fw-bold mb-1">
                                R$ {{ number_format($product->price, 2, ',', '.') }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Formulário do Carrinho -->
                <div class="cart-form mt-5 pt-4 border-top">
                    @auth
                       
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="d-grid gap-3">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 shadow-sm">
                                <i class="fas fa-shopping-cart me-2"></i>Comprar Agora
                            </button>
                        </form>
                    @else
                        <div class="d-grid gap-3">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 py-3 shadow-sm">
                                <i class="fas fa-sign-in-alt me-2"></i>Login para Comprar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .product-image {
        transition: transform 0.3s ease;
    }
    
    .product-image:hover {
        transform: scale(1.02);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #198754 0%, #157347 100%);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover, .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .product-info {
        background: #fff;
        border-radius: 12px;
    }
    
    .transition-all {
        transition: all 0.3s ease;
    }
    
    .transition-all:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    @media (max-width: 768px) {
        .display-5 {
            font-size: 2rem;
        }
        
        .display-4 {
            font-size: 2.5rem;
        }
        
        .badge {
            font-size: 0.8rem;
            padding: 0.5rem 1rem;
        }
    }
</style>

@endsection