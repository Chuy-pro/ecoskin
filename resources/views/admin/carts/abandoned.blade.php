@extends('layouts.admin')

@section('title', 'Carritos Abandonados')

@section('content')
<style>
    .cart-alert-normal { border-left: 5px solid #28a745; }
    .cart-alert-warning { border-left: 5px solid #ffc107; background-color: rgba(255, 193, 7, 0.05); }
    .cart-alert-critical { border-left: 5px solid #dc3545; background-color: rgba(220, 53, 69, 0.05); }
    
    .high-value-badge {
        background-color: #ffd700;
        color: #000;
        font-weight: bold;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
        text-transform: uppercase;
        margin-left: 5px;
    }

    .btn-action {
        padding: 4px 10px;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
</style>
<div class="card admin-card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Usuarios con productos en el carrito</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light text-muted small">
                    <tr>
                        <th>Cliente</th>
                        <th>Estado de Abandono</th>
                        <th>Productos</th>
                        <th class="text-end">Total Estimado</th>
                        <th class="text-end">Acciones de Recuperación</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carts as $cart)
                    @php
                        $total = collect($cart->items)->reduce(function($carry, $item) {
                            return $carry + ($item['price'] * $item['quantity']);
                        }, 0);
                        
                        $hours = $cart->updated_at->diffInHours(now());
                        $days = $cart->updated_at->diffInDays(now());
                        
                        $alertClass = 'cart-alert-normal';
                        if ($days >= 5) $alertClass = 'cart-alert-critical';
                        elseif ($days >= 2) $alertClass = 'cart-alert-warning';
                        
                        $recoveryUrl = url('/cart');
                    @endphp
                    <tr class="{{ $alertClass }}">
                        <td>
                            <div class="fw-bold text-dark">{{ $cart->user->name }}</div>
                            <div class="text-muted small">{{ $cart->user->email }}</div>
                        </td>
                        <td>
                            <div>
                                @if($days >= 5)
                                    <span class="badge bg-danger">Urgente (> 5 días)</span>
                                @elseif($days >= 2)
                                    <span class="badge bg-warning text-dark">Alerta (> 2 días)</span>
                                @else
                                    <span class="badge bg-info">Reciente ({{ $cart->updated_at->diffForHumans() }})</span>
                                @endif
                            </div>
                            <small class="text-muted">{{ $cart->updated_at->format('d/m/Y H:i') }}</small>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-link btn-sm text-decoration-none dropdown-toggle p-0" type="button" data-bs-toggle="dropdown">
                                    {{ count($cart->items) }} productos
                                </button>
                                <ul class="dropdown-menu shadow-sm border-0 p-3" style="min-width: 250px;">
                                    @foreach($cart->items as $item)
                                    <li class="mb-2 border-bottom pb-2">
                                        <div class="small fw-bold text-dark">{{ $item['name'] }}</div>
                                        <div class="d-flex justify-content-between small text-muted">
                                            <span>x{{ $item['quantity'] }}</span>
                                            <span>${{ number_format($item['price'], 2) }}</span>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        <td class="text-end">
                            <span class="fs-5 fw-bold @if($total >= 1000) text-danger @endif">
                                ${{ number_format($total, 2) }}
                            </span>
                            @if($total >= 1000)
                                <div><span class="high-value-badge"><i class="bi bi-gem"></i> Alto Valor</span></div>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <button class="btn btn-sm btn-success btn-action" onclick="sendReminder({{ $cart->id }}, this)" title="Enviar Correo de Recordatorio">
                                    <i class="bi bi-envelope-paper"></i> Recuardar
                                </button>
                                <a href="mailto:{{ $cart->user->email }}?subject=EcoSkin - ¿Podemos ayudarte con tu carrito?" class="btn btn-sm btn-outline-primary btn-action" title="Contactar vía Email">
                                    <i class="bi bi-chat-dots"></i> Contactar
                                </a>
                                <button class="btn btn-sm btn-outline-secondary btn-action" onclick="copyRecoveryLink('{{ $recoveryUrl }}')" title="Copiar Link de Recuperación">
                                    <i class="bi bi-link-45deg"></i> Link
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">No hay carritos abandonados actualmente.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function sendReminder(cartId, btn) {
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';

        $.post(`{{ url('/admin/carts') }}/${cartId}/remind`, {
            _token: "{{ csrf_token() }}"
        }, function(response) {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            
            if (response.success) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }).fail(function(xhr) {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            Swal.fire('Error', 'No se pudo enviar el recordatorio.', 'error');
        });
    }

    function copyRecoveryLink(url) {
        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Link copiado al portapapeles',
                showConfirmButton: false,
                timer: 2000
            });
        });
    }
</script>
@endpush
