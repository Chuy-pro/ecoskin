@extends('layouts.admin')

@section('title', 'Gestión de Pedidos')

@section('content')
<style>
    /* Estilos para la tabla y selección */
    .table-hover tbody tr.selected {
        background-color: rgba(88, 98, 74, 0.05) !important;
        transition: background-color 0.3s ease;
    }
    
    .order-checkbox {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    /* Barra de acciones masivas */
    .bulk-actions-bar {
        position: fixed;
        bottom: -150px;
        left: 50%;
        transform: translateX(-50%);
        background: #2d2d26;
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 1100;
        transition: bottom 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        max-width: 95%;
        flex-wrap: wrap;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .bulk-actions-bar {
            padding: 10px 15px;
            border-radius: 20px;
            gap: 5px;
        }
        .bulk-actions-bar .me-3 {
            margin-right: 0 !important;
            border-right: none !important;
            padding-right: 0 !important;
            width: 100%;
            text-align: center;
            margin-bottom: 5px;
        }
    }

    .bulk-actions-bar.show {
        bottom: 30px;
    }

    .bulk-actions-bar .count-badge {
        background: #BA9B72;
        color: #2d2d26;
        font-weight: bold;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
    }

    .bulk-btn {
        border-radius: 20px;
        padding: 5px 15px;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    /* Estados de colores */
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.75rem;
    }
    .status-pending { background-color: #fff3cd; color: #856404; }
    .status-processing { background-color: #d1ecf1; color: #0c5460; }
    .status-shipped { background-color: #cce5ff; color: #004085; }
    .status-completed { background-color: #d4edda; color: #155724; }
    .status-cancelled { background-color: #f8d7da; color: #721c24; }

    /* Animación de feedback */
    @keyframes successFlash {
        0% { background-color: rgba(40, 167, 69, 0.2); }
        100% { background-color: transparent; }
    }
    .flash-success {
        animation: successFlash 1s ease-out;
    }
</style>
<div class="card admin-card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Todos los Pedidos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" id="selectAllOrders" class="form-check-input order-checkbox">
                        </th>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th class="d-none d-md-table-cell">Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr id="order-row-{{ $order->id }}">
                        <td>
                            <input type="checkbox" class="form-check-input order-checkbox order-select" value="{{ $order->id }}">
                        </td>
                        <td class="fw-bold text-muted small">#{{ $order->id }}</td>
                        <td>
                            <div class="fw-bold">{{ $order->user->name }}</div>
                            <small class="text-muted d-md-none">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                        </td>
                        <td class="text-muted small d-none d-md-table-cell">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="fw-bold">${{ number_format($order->total, 2) }}</td>
                        <td id="order-status-{{ $order->id }}">
                            <span class="status-badge status-{{ $order->status }}">
                                @php
                                    $statusNames = [
                                        'pending' => 'Pendiente',
                                        'processing' => 'Procesando',
                                        'shipped' => 'Enviado',
                                        'completed' => 'Completado',
                                        'cancelled' => 'Cancelado'
                                    ];
                                @endphp
                                {{ $statusNames[$order->status] ?? $order->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-info" title="Ver Detalles">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <select class="form-select form-select-sm d-inline-block w-auto" onchange="updateOrderStatus({{ $order->id }}, this.value)">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Procesando</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Enviado</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completado</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No hay pedidos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Barra de acciones masivas -->
<div class="bulk-actions-bar" id="bulkActionsBar">
    <div class="d-flex align-items-center me-3 border-end pe-3 border-secondary">
        <span class="count-badge" id="selectedCount">0</span>
        <span class="ms-2 small">pedidos seleccionados</span>
    </div>
    <button class="btn btn-sm btn-info bulk-btn" onclick="applyBulkAction('shipped', this)">
        <i class="bi bi-truck me-1"></i> Enviado
    </button>
    <button class="btn btn-sm btn-success bulk-btn" onclick="applyBulkAction('completed', this)">
        <i class="bi bi-check-circle me-1"></i> Completar
    </button>
    <button class="btn btn-sm btn-outline-danger bulk-btn" onclick="applyBulkAction('cancelled', this)">
        <i class="bi bi-x-circle me-1"></i> Cancelar
    </button>
    <button class="btn btn-link btn-sm text-white ms-2" onclick="deselectAll()">
        Cancelar
    </button>
</div>
@endsection

@push('scripts')
<script>
    const statusNames = {
        'pending': 'Pendiente',
        'processing': 'Procesando',
        'shipped': 'Enviado',
        'completed': 'Completado',
        'cancelled': 'Cancelado'
    };

    $(document).ready(function() {
        // Manejo de checkboxes
        $('#selectAllOrders').on('change', function() {
            $('.order-select').prop('checked', $(this).prop('checked'));
            updateSelectionUI();
        });

        $(document).on('change', '.order-select', function() {
            updateSelectionUI();
        });
    });

    function updateSelectionUI() {
        const selected = $('.order-select:checked');
        const count = selected.length;
        
        // Highlight de filas
        $('.order-select').each(function() {
            if ($(this).prop('checked')) {
                $(this).closest('tr').addClass('selected');
            } else {
                $(this).closest('tr').removeClass('selected');
            }
        });

        // Barra flotante
        if (count > 0) {
            $('#selectedCount').text(count);
            $('#bulkActionsBar').addClass('show');
        } else {
            $('#bulkActionsBar').removeClass('show');
            $('#selectAllOrders').prop('checked', false);
        }
    }

    function deselectAll() {
        $('.order-select, #selectAllOrders').prop('checked', false);
        updateSelectionUI();
    }

    function updateOrderStatus(orderId, status) {
        $(`#order-row-${orderId}`).css('opacity', '0.6');
        
        $.post("{{ url('/admin/orders') }}/" + orderId + "/status", {
            _token: "{{ csrf_token() }}",
            status: status
        }, function(response) {
            $(`#order-row-${orderId}`).css('opacity', '1');
            if (response.success) {
                updateRowUI(orderId, status);
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Estado actualizado',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        });
    }

    function applyBulkAction(status, btn) {
        const ids = [];
        $('.order-select:checked').each(function() {
            ids.push($(this).val());
        });

        if (ids.length === 0) return;

        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

        $.ajax({
            url: "{{ route('admin.orders.bulk-status') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                ids: ids,
                status: status
            },
            success: function(response) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                
                if (response.success) {
                    ids.forEach(id => {
                        updateRowUI(id, status);
                        $(`#order-row-${id}`).addClass('flash-success');
                        setTimeout(() => $(`#order-row-${id}`).removeClass('flash-success'), 1200);
                    });
                    
                    deselectAll();
                    
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            },
            error: function(xhr) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                Swal.fire('Error', 'No se pudieron actualizar los pedidos.', 'error');
            }
        });
    }

    function updateRowUI(id, status) {
        const badge = $(`#order-status-${id} .status-badge`);
        badge.attr('class', `status-badge status-${status}`);
        badge.text(statusNames[status] || status);
        
        // Actualizar el select también para que coincida si el usuario lo ve
        $(`#order-row-${id} select`).val(status);
    }
</script>
@endpush
