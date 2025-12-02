@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Título -->
    <div class="mb-4">
        <h1 class="fw-bold text-dark">Checkout</h1>
        <p class="text-muted">Finalize sua compra</p>
    </div>

    <div class="row g-4">
        <!-- Resumo do Pedido -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-4">Resumo do Pedido</h4>
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço</th>
                                    <th>Quantidade</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr>
                                    <td>{{ $item['model'] }}</td>
                                    <td>R$ {{ number_format($item['price'], 2, ',', '.') }}</td>
                                    <td>{{ $item['quantity'] }}</td>
                                    <td>R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total:</td>
                                    <td class="fw-bold text-primary">R$ {{ number_format($total, 2, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informações de Pagamento -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-4">Pagamento</h4>
                    
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nome no Cartão</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   pattern="[A-Z\s]+" title="Apenas letras maiúsculas são permitidas" 
                                   maxlength="50" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="card" class="form-label fw-semibold">Número do Cartão</label>
                            <input type="text" class="form-control" id="card" name="card_number"
                                   pattern="[\d\s]{13,19}" title="Número do cartão deve ter entre 13 e 19 dígitos"
                                   maxlength="19" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="expiry" class="form-label fw-semibold">Validade</label>
                                <input type="text" class="form-control" id="expiry" name="expiry"
                                       pattern="(0[1-9]|1[0-2])\/\d{2}" title="Formato: MM/AA"
                                       placeholder="MM/AA" maxlength="5" required>
                            </div>
                            <div class="col-md-6">
                                <label for="cvv" class="form-label fw-semibold">CVV</label>
                                <input type="text" class="form-control" id="cvv" name="cvv"
                                       pattern="\d{3,4}" title="CVV deve ter 3 ou 4 dígitos"
                                       maxlength="4" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2">Finalizar Compra</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }
    
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem 1rem;
    }
    
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .table th {
        font-weight: 600;
        color: #495057;
    }
    
    .form-text {
        font-size: 0.8rem;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const cardInput = document.getElementById('card');
    const expiryInput = document.getElementById('expiry');
    const cvvInput = document.getElementById('cvv');
    const checkoutForm = document.getElementById('checkoutForm');

    // 1. Nome - Converter para maiúsculas em tempo real
    nameInput.addEventListener('input', function(e) {
        // Remove números e caracteres especiais, mantém apenas letras e espaços
        let value = e.target.value.toUpperCase();
        value = value.replace(/[^A-Z\s]/g, '');
        e.target.value = value;
    });

    // 2. Número do cartão - Formatar e limitar caracteres
    cardInput.addEventListener('input', function(e) {
        // Remove tudo que não for número
        let value = e.target.value.replace(/\D/g, '');
        
        // Limita a 16 dígitos (ou 19 com espaços)
        if (value.length > 16) {
            value = value.substring(0, 16);
        }
        
        // Adiciona espaço a cada 4 dígitos
        value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
        
        e.target.value = value;
    });

    // 3. Validade - Formatar com / e limitar caracteres
    expiryInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        
        // Limita a 4 dígitos
        if (value.length > 4) {
            value = value.substring(0, 4);
        }
        
        // Adiciona / após 2 dígitos
        if (value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2);
        }
        
        // Valida mês (01-12)
        if (value.length >= 2) {
            let month = parseInt(value.substring(0, 2));
            if (month < 1 || month > 12) {
                // Reseta se mês inválido
                value = value.substring(0, 1);
            }
        }
        
        e.target.value = value;
    });

    // 4. CVV - Limitar a 3 ou 4 dígitos
    cvvInput.addEventListener('input', function(e) {
        // Remove tudo que não for número
        let value = e.target.value.replace(/\D/g, '');
        
        // Limita a 4 dígitos (para AMEX que tem 4)
        if (value.length > 4) {
            value = value.substring(0, 4);
        }
        
        e.target.value = value;
    });

    // 5. Validação antes de enviar o formulário
    checkoutForm.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Valida nome (apenas letras maiúsculas e espaços)
        const namePattern = /^[A-Z\s]+$/;
        if (!namePattern.test(nameInput.value.trim())) {
            alert('Nome deve conter apenas letras maiúsculas');
            nameInput.focus();
            isValid = false;
        }
        
        // Valida número do cartão (13-19 dígitos)
        const cardDigits = cardInput.value.replace(/\s/g, '');
        if (cardDigits.length < 13 || cardDigits.length > 19) {
            alert('Número do cartão deve ter entre 13 e 19 dígitos');
            cardInput.focus();
            isValid = false;
        }
        
        // Valida validade (formato MM/AA e mês válido)
        const expiryPattern = /^(0[1-9]|1[0-2])\/\d{2}$/;
        if (!expiryPattern.test(expiryInput.value)) {
            alert('Validade deve estar no formato MM/AA (ex: 12/25)');
            expiryInput.focus();
            isValid = false;
        }
        
        // Valida CVV (3 ou 4 dígitos)
        const cvvPattern = /^\d{3,4}$/;
        if (!cvvPattern.test(cvvInput.value)) {
            alert('CVV deve ter 3 ou 4 dígitos');
            cvvInput.focus();
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
@endsection