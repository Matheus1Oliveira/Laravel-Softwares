@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row align-items-center mb-5 pb-5 border-bottom">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h1 class="fw-bold display-5 mb-4 text-dark">
                <span class="text-primary">TechSoft Store</span> - 
                Sua Loja de Softwares
            </h1>
            <p class="lead text-muted mb-4">
                Descubra os melhores softwares para todas as plataformas. 
                De ferramentas essenciais a soluções profissionais, tudo em um só lugar.
            </p>
            <div class="d-flex flex-column flex-sm-row gap-3">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4 py-3 fw-semibold">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>Explorar Softwares
                </a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="position-relative">
                <div class="bg-primary rounded-3 p-4 p-lg-5 shadow-lg">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="bg-white rounded-2 p-3 text-center h-100">
                                <i class="bi bi-windows text-primary fs-1 mb-3"></i>
                                <h5 class="fw-semibold mb-0">Windows</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-2 p-3 text-center h-100">
                                <i class="bi bi-apple text-primary fs-1 mb-3"></i>
                                <h5 class="fw-semibold mb-0">macOS</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-2 p-3 text-center h-100">
                                <i class="bi bi-ubuntu text-primary fs-1 mb-3"></i>
                                <h5 class="fw-semibold mb-0">Linux</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-2 p-3 text-center h-100">
                                <i class="bi bi-globe text-primary fs-1 mb-3"></i>
                                <h5 class="fw-semibold mb-0">Web</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    :root {
        --bs-primary: #4361ee;
        --bs-success: #06d6a0;
        --bs-warning: #ffd166;
        --bs-danger: #ef476f;
        --bs-info: #4cc9f0;
        --bs-purple: #7209b7;
    }
    
    .text-purple {
        color: var(--bs-purple) !important;
    }
    
    .bg-purple {
        background-color: var(--bs-purple) !important;
    }
    
    .bg-purple.bg-opacity-10 {
        background-color: rgba(114, 9, 183, 0.1) !important;
    }
    
    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1) !important;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--bs-primary) 0%, #3a0ca3 100%);
        border: none;
        border-radius: 10px;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        background: linear-gradient(135deg, #3a0ca3 0%, var(--bs-primary) 100%);
    }
    
    .btn-outline-primary {
        border: 2px solid var(--bs-primary);
        color: var(--bs-primary);
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        background-color: var(--bs-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.2);
    }
    
    .border-bottom {
        border-bottom: 1px solid rgba(0,0,0,0.1) !important;
    }
    
    .display-5 {
        font-size: 2.8rem;
        font-weight: 700;
        line-height: 1.2;
    }
    
    .lead {
        font-size: 1.1rem;
        line-height: 1.6;
    }
    
    @media (max-width: 768px) {
        .display-5 {
            font-size: 2.2rem;
        }
        
        .btn-lg {
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
        }
    }
    
    /* Animação suave para seções */
    .py-5 {
        animation: fadeIn 0.6s ease-out;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection