@component('mail::message')
# ¡Hola, {{ $user->name }}! 🌿

Hemos notado que dejaste algunos productos increíbles en tu carrito de **EcoSkin**. No queremos que te pierdas la oportunidad de disfrutar de nuestra cosmética natural y sostenible.

### Tu Carrito Pendiente:

@foreach($cart->items as $item)
* **{{ $item['name'] }}** (x{{ $item['quantity'] }}) - ${{ number_format($item['price'], 2) }}
@endforeach

**Total Estimado: ${{ number_format($total, 2) }}**

Regresa ahora y completa tu pedido antes de que se agoten tus productos favoritos.

@component('mail::button', ['url' => url('/cart'), 'color' => 'success'])
Completar mi Compra
@endcomponent

Si tienes alguna pregunta o necesitas ayuda con tu pedido, no dudes en contactarnos.

Gracias,<br>
El equipo de {{ config('app.name') }}
@endcomponent
