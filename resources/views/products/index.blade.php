@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Título -->
    <div class="mb-5">
        <h1 class="fw-bold text-dark">Softwares</h1>
        <p class="text-muted">Encontre os melhores softwares para todas as plataformas</p>
    </div>

    <!-- Lista de Produtos -->
    <div class="row g-4" id="products-container">
        @foreach($products as $product)
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm h-100 transition-all">
                <!-- Imagem -->
                <div class="position-relative overflow-hidden" style="height: 180px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    @if($product->image)
                    <img 
                        src="{{ asset('images/' . $product->image) }}" 
                        class="card-img-top h-100 object-fit-contain p-3" 
                        alt="{{ $product->nome }}"
                        style="object-fit: contain;"
                        onerror="this.src='https://via.placeholder.com/300x150/e9ecef/6c757d?text=Software'"
                    >
                    @else
                    <div class="h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="fas fa-desktop fa-3x text-muted mb-2"></i>
                        <span class="text-muted small">{{ $product->nome }}</span>
                    </div>
                    @endif
                    
                    <!-- Badge SO -->
                    <div class="position-absolute top-0 end-0 m-2">
                        <span class="badge bg-dark opacity-75">
                            {{ Str::limit($product->SO, 15) }}
                        </span>
                    </div>
                </div>

                <!-- Informações -->
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-semibold text-dark mb-2">{{ $product->nome }}</h5>
                    
                    <div class="mb-2">
                        <span class="badge bg-light text-dark border">
                            {{ $product->fabricante }}
                        </span>
                    </div>
                    
                    <p class="small text-muted mb-3">
                        <i class="fas fa-desktop me-1"></i>
                        {{ $product->SO }}
                    </p>
                    
                    <!-- Preço -->
                    <div class="mt-auto">             
                        @if($product->price == 0.00)
                        <p class="h5 fw-bold text-success mb-3">GRATUITO</p>
                        @else
                        <p class="h5 fw-bold text-primary mb-3">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                        @endif
                        <!-- Ações -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-info-circle me-1"></i> Detalhes
                            </a>
                            
                            @auth
                               
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-shopping-cart me-1"></i> Adicionar ao Carrinho
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login para comprar
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Mensagem quando não houver produtos -->
    <div id="no-products" class="text-center py-5 d-none">
        <i class="fas fa-search fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">Nenhum software encontrado</h4>
        <p class="text-muted">Tente ajustar os filtros para ver mais resultados</p>
    </div>

    <!-- Paginação -->
    @if($products->hasPages())
    <div class="row mt-5">
        <div class="col-12">
            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .transition-all {
        transition: all 0.3s ease;
    }
    
    .transition-all:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .object-fit-contain {
        object-fit: contain;
    }
    
    .card {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        border: none;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #198754 0%, #157347 100%);
        border: none;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #0b5ed7 0%, #0a58ca 100%);
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #157347 0%, #146c43 100%);
    }
    
    .btn-outline-primary:hover {
        background: #0d6efd;
        color: white;
    }
    
    .badge.bg-light {
        font-size: 0.75em;
        font-weight: 500;
    }
</style>

@endsection