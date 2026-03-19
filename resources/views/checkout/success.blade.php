@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white py-4 text-center">
                    <i class="bi bi-check-circle-fill display-1 mb-3"></i>
                    <h2 class="fw-bold">¡Pago Exitoso!</h2>
                    <p class="mb-0">Gracias por tu compra, {{ $order->user->name }}</p>
                </div>
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h4 class="text-muted">ID del Pedido: <span class="text-dark fw-bold">#{{ $order->id }}</span></h4>
                        <h1 class="display-4 fw-bold text-success">${{ number_format($order->total, 2) }}</h1>
                    </div>

                    <div class="order-details bg-light p-4 rounded-4 mb-4">
                        <h5 class="fw-bold mb-3">Resumen del Pedido</h5>
                        <ul class="list-unstyled mb-0">
                            @foreach($order->items as $item)
                                <li class="d-flex justify-content-between mb-2">
                                    <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                                    <span class="fw-bold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                </li>
                            @endforeach
                            <hr>
                            <li class="d-flex justify-content-between">
                                <span class="fw-bold">Método de Pago:</span>
                                <span>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                            </li>
                        </ul>
                    </div>

                    @if($order->payment_method === 'bank_transfer')
                        <div class="alert alert-info rounded-4 p-4 mb-4 border-0">
                            <h5 class="fw-bold"><i class="bi bi-bank me-2"></i>Instrucciones de Transferencia</h5>
                            <p class="mb-2">Por favor realice el depósito a la siguiente cuenta:</p>
                            <ul class="mb-0">
                                <li><strong>Banco:</strong> Banco Ejemplo</li>
                                <li><strong>Cuenta:</strong> 1234 5678 9012</li>
                                <li><strong>ID de Referencia:</strong> #{{ $order->id }}</li>
                            </ul>
                            <p class="mt-3 mb-0 small text-muted">Su pedido será procesado una vez confirmado el depósito.</p>
                        </div>
                    @endif

                    <div class="d-grid gap-2 mb-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ route('checkout.receipt.download', $order->id) }}" class="btn btn-outline-success btn-lg w-100 rounded-pill shadow-sm">
                                    <i class="bi bi-file-earmark-pdf-fill me-2"></i>Descargar
                                </a>
                            </div>
                            <div class="col-6">
                                <button onclick="printReceipt(event)" class="btn btn-outline-primary btn-lg w-100 rounded-pill shadow-sm">
                                    <i class="bi bi-printer-fill me-2"></i>Imprimir
                                </button>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ route('checkout.ticket.download', $order->id) }}" class="btn btn-outline-dark btn-lg w-100 rounded-pill shadow-sm">
                                    <i class="bi bi-receipt-cutoff me-2"></i>Ticket PDF
                                </a>
                            </div>
                            <div class="col-6">
                                <button onclick="printTicket(event)" class="btn btn-dark btn-lg w-100 rounded-pill shadow-sm">
                                    <i class="bi bi-printer me-2"></i>Mini-Impresora
                                </button>
                            </div>
                        </div>
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg rounded-pill shadow-sm mt-2">
                            <i class="bi bi-house-door-fill me-2"></i>Volver al Inicio
                        </a>
                    </div>

                    <iframe id="receiptFrame" src="{{ route('checkout.receipt.print', $order->id) }}" style="display:none;"></iframe>
                    <iframe id="ticketFrame" src="{{ route('checkout.ticket.print', $order->id) }}" style="display:none;"></iframe>

                    <script>
                        // Limpiar el carrito local al cargar la página de éxito
                        document.addEventListener('DOMContentLoaded', function() {
                            if (typeof saveCart === 'function') {
                                saveCart([]);
                                console.log('Cart cleared on success');
                            }
                        });

                        function printReceipt(event) {
                            handlePrint('receiptFrame', event);
                        }

                        function printTicket(event) {
                            const btn = event.currentTarget;
                            const originalHtml = btn.innerHTML;
                            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Imprimiendo...';
                            btn.disabled = true;

                            // First attempt: Server-side Hardware Printing (Raw)
                            fetch("{{ route('checkout.ticket.raw-print', $order->id) }}", {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                btn.innerHTML = originalHtml;
                                btn.disabled = false;
                                
                                if (data.success) {
                                    // Hardware printing worked!
                                    alert('Impresión enviada a SPM-80330');
                                } else {
                                    console.warn('Real printing failed:', data.message);
                                    // Fallback to browser print
                                    handlePrint('ticketFrame', event);
                                }
                            })
                            .catch(error => {
                                btn.innerHTML = originalHtml;
                                btn.disabled = false;
                                console.error('Error fetching raw print:', error);
                                // Fallback to browser print
                                handlePrint('ticketFrame', event);
                            });
                        }

                        function handlePrint(frameId, event) {
                            const frame = document.getElementById(frameId);
                            
                            if (frame.contentWindow && frame.contentWindow.document.readyState === 'complete') {
                                try {
                                    frame.contentWindow.focus();
                                    frame.contentWindow.print();
                                } catch (e) {
                                    console.error('Error al imprimir:', e);
                                    window.open(frame.src + '?print=1', '_blank');
                                }
                            } else {
                                const btn = event.currentTarget;
                                const originalHtml = btn.innerHTML;
                                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                                btn.disabled = true;

                                frame.onload = function() {
                                    btn.innerHTML = originalHtml;
                                    btn.disabled = false;
                                    frame.contentWindow.focus();
                                    frame.contentWindow.print();
                                };
                            }
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card { transition: transform 0.3s ease; }
    .card:hover { transform: translateY(-5px); }
</style>
@endsection
