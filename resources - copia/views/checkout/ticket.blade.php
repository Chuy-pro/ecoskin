<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #{{ $order->id }}</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'Courier', monospace;
            width: 80mm;
            margin: 0;
            padding: 5mm;
            font-size: 12px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .dashed-line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .header { margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .info { margin-bottom: 10px; font-size: 11px; }
        .items { width: 100%; border-collapse: collapse; }
        .items td { padding: 2px 0; vertical-align: top; }
        .total-section { margin-top: 10px; }
        .footer { margin-top: 15px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header text-center">
        <h2>EcoSkin</h2>
        <p>Cosmética Natural</p>
        <p>TICKET DE VENTA</p>
    </div>

    <div class="info">
        Ticket: #{{ $order->id }}<br>
        Fecha: {{ $order->created_at->format('d/m/Y H:i') }}<br>
        Cliente: {{ $order->user->name }}<br>
        Pago: {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
    </div>

    <div class="dashed-line"></div>

    <table class="items">
        <thead>
            <tr>
                <th class="text-left">Prod.</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ substr($item->product->name, 0, 15) }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="dashed-line"></div>

    <div class="total-section">
        <table style="width: 100%;">
            <tr class="bold">
                <td>TOTAL:</td>
                <td class="text-right">${{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="dashed-line"></div>

    <div class="footer text-center">
        <p>¡Gracias por tu compra!</p>
        <p>www.ecoskin.com</p>
        <p>Visítanos pronto</p>
    </div>

    <script>
        // Auto-print if opened in browser
        window.onload = function() {
            if (window.location.search.includes('print=1')) {
                window.print();
                setTimeout(window.close, 1000);
            }
        };
    </script>
</body>
</html>
