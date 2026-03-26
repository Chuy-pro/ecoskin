<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Pago - #{{ $order->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 40px;
            background: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 28px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0;
            color: #7f8c8d;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .info-col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .info-label {
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th {
            background: #f8f9fa;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }
        .text-right {
            text-align: right;
        }
        .totals {
            margin-top: 20px;
            border-top: 2px solid #2c3e50;
            padding-top: 10px;
        }
        .total-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .total-label {
            display: table-cell;
            text-align: right;
            padding-right: 20px;
            font-weight: bold;
        }
        .total-value {
            display: table-cell;
            width: 120px;
            text-align: right;
            font-weight: bold;
        }
        .grand-total {
            font-size: 20px;
            color: #198754;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>EcoSkin</h1>
        <p>Cosmética Natural & Artesanal</p>
        <p>Comprobante de Compra #{{ $order->id }}</p>
    </div>

    <div class="info-grid">
        <div class="info-col">
            <span class="info-label">Cliente:</span>
            {{ $order->user->name }}<br>
            {{ $order->user->email }}
        </div>
        <div class="info-col text-right">
            <span class="info-label">Fecha del Pedido:</span>
            {{ $order->created_at->format('d/m/Y H:i') }}<br>
            <span class="info-label">Método de Pago:</span>
            {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th class="text-right">Precio Unit.</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="text-right">${{ number_format($item->price, 2) }}</td>
                    <td class="text-right">${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="total-row grand-total">
            <div class="total-label">TOTAL PAGADO:</div>
            <div class="total-value">${{ number_format($order->total, 2) }}</div>
        </div>
    </div>

    <div class="footer">
        <p>Gracias por elegir EcoSkin. Tu belleza, naturalmente.</p>
        <p>Este documento es un comprobante de compra válido para el seguimiento de tu pedido.</p>
    </div>
</body>
</html>
