@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Finalizar pedido</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="bg-white rounded shadow p-6 grid gap-4 max-w-xl" id="checkout-form">
        @csrf

        <label>Tipo de entrega
            <select name="delivery_type" id="delivery_type" class="border rounded w-full p-2" onchange="toggleDelivery()">
                @foreach (\App\Enums\DeliveryType::cases() as $t)
                    <option value="{{ $t->value }}"
                        {{ $t->value === 'delivery' && $cart->subtotal() < 15 ? 'disabled' : '' }}>
                        {{ $t->label() }}
                        {{ $t->value === 'delivery' && $cart->subtotal() < 15 ? '(Mínimo S/ 15.00)' : '' }}
                    </option>
                @endforeach
            </select>
        </label>

        <!-- Alerta roja (Oculta por defecto) -->
        <div id="alerta_delivery" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm" style="display: none;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <strong>Atención:</strong> El monto mínimo para Delivery es de <strong>S/ 15.00</strong>. Tu subtotal actual es de S/ {{ number_format($cart->subtotal(), 2) }}. Debes agregar más productos o elegir "Recojo en tienda".
        </div>

        <!-- Contenedor Zona -->
        <div id="delivery_zone_container" style="display: none;">
            <label>Zona de delivery
                <select name="delivery_zone_id" id="delivery_zone_id" class="border rounded w-full p-2" onchange="updateTotals()">
                    <option value="" data-fee="0">— Seleccione zona —</option>
                    @foreach ($zones as $z)
                        <option value="{{ $z->id }}" data-fee="{{ $z->fee }}">
                            {{ $z->name }} (S/ {{ number_format($z->fee, 2) }})
                        </option>
                    @endforeach
                </select>
            </label>
        </div>

        <!-- Contenedor Dirección -->
        <div id="address_container" style="display: none;">
            <label>Dirección
                <input name="address" id="address_input" value="{{ old('address') }}" class="border rounded w-full p-2">
            </label>
        </div>

        <label>Teléfono
            <input name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="border rounded w-full p-2">
        </label>

        <!-- Método de Pago -->
        <div>
            <label>Método de pago
                <select name="payment_method" id="payment_method" class="border rounded w-full p-2">
                    @foreach (\App\Enums\PaymentMethod::cases() as $m)
                        <option value="{{ $m->value }}">{{ $m->label() }}</option>
                    @endforeach
                </select>
            </label>

            <!-- Contenedor para el QR de Pago (Oculto por defecto) -->
            <div id="qr_container" class="bg-gray-50 border border-gray-200 rounded p-4 text-center mt-3" style="display: none;">
                <p class="font-bold text-gray-800 mb-2">Escanea el QR para pagar con <span id="qr_brand">Yape</span></p>
                <!-- Asegúrate de tener la imagen en public/images/qr-yape-plin.png -->
               <!-- Cambia w-48 h-48 por w-72 h-72 -->
<img src="{{ asset('images/qr-yape-plin.jpeg.jpeg') }}" alt="QR de Pago" class="mx-auto w-72 h-72 object-contain rounded shadow-sm mb-2">
                <p class="text-xs text-gray-500">Una vez realizado el pago, presiona "Confirmar pedido".</p>
            </div>
        </div>

        <label>Notas
            <textarea name="notes" class="border rounded w-full p-2">{{ old('notes') }}</textarea>
        </label>
       <label>Horario de entrega/recojo
    <select name="delivery_time" class="border rounded w-full p-2">
        <option value="10:00 - 12:00">10:00 AM - 12:00 PM</option>
        <option value="12:00 - 14:00">12:00 PM - 02:00 PM</option>
        <option value="16:00 - 18:00">04:00 PM - 06:00 PM</option>
    </select>
</label>
        <div class="border-t pt-4 mt-2">
            <p class="flex justify-between">
                <span>Subtotal:</span>
                <span>S/ {{ number_format($cart->subtotal(), 2) }}</span>
            </p>

            <p class="flex justify-between text-gray-600" id="delivery_fee_row" style="display: none;">
                <span>Costo de Delivery:</span>
                <span id="delivery_fee_display">S/ 0.00</span>
            </p>

            <p class="font-bold text-lg mt-2 flex justify-between border-t pt-2">
                <span>Total a Pagar:</span>
                <span id="total_display">S/ {{ number_format($cart->subtotal(), 2) }}</span>
            </p>
        </div>

        <button type="submit" id="submit_btn" class="bg-amber-600 text-white rounded py-2 mt-4 hover:bg-amber-700 transition">Confirmar pedido</button>
    </form>

    <!-- 👇 SCRIPTS AL FINAL 👇 -->
    <script>
        const subtotalBase = {{ $cart->subtotal() }};
        const montoMinimoDelivery = 15.00;

        // 1. Lógica del Delivery
        function toggleDelivery() {
            const type = document.getElementById('delivery_type').value;
            const isDelivery = type.toLowerCase().includes('delivery') || type === 'delivery';

            const alerta = document.getElementById('alerta_delivery');
            const zoneContainer = document.getElementById('delivery_zone_container');
            const addressContainer = document.getElementById('address_container');
            const feeRow = document.getElementById('delivery_fee_row');
            const submitBtn = document.getElementById('submit_btn');
            const addressInput = document.getElementById('address_input');

            if (isDelivery) {
                zoneContainer.style.display = 'block';
                addressContainer.style.display = 'block';
                feeRow.style.display = 'flex';

                if (subtotalBase < montoMinimoDelivery) {
                    alerta.style.display = 'block';
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    alerta.style.display = 'none';
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            } else {
                alerta.style.display = 'none';
                zoneContainer.style.display = 'none';
                addressContainer.style.display = 'none';
                feeRow.style.display = 'none';

                document.getElementById('delivery_zone_id').value = '';
                addressInput.value = '';

                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
            updateTotals();
        }

        // 2. Lógica de los Totales
        function updateTotals() {
            const zoneSelect = document.getElementById('delivery_zone_id');
            const selectedOption = zoneSelect.options[zoneSelect.selectedIndex];
            const deliveryFee = parseFloat(selectedOption.getAttribute('data-fee')) || 0;

            const type = document.getElementById('delivery_type').value;
            const isDelivery = type.toLowerCase().includes('delivery') || type === 'delivery';

            const finalDeliveryFee = isDelivery ? deliveryFee : 0;
            const total = subtotalBase + finalDeliveryFee;

            document.getElementById('delivery_fee_display').innerText = 'S/ ' + finalDeliveryFee.toFixed(2);
            document.getElementById('total_display').innerText = 'S/ ' + total.toFixed(2);
        }

        // 3. Lógica del QR (Yape / Plin)
        function toggleQr() {
            const paymentMethod = document.getElementById('payment_method').value;
            const qrContainer = document.getElementById('qr_container');
            const qrBrand = document.getElementById('qr_brand');

            // Asumiendo que los valores en tu Enum son 'yape' y 'plin'
            if (paymentMethod === 'yape' || paymentMethod === 'plin') {
                qrContainer.style.display = 'block';
                qrBrand.innerText = paymentMethod === 'yape' ? 'Yape' : 'Plin';
            } else {
                qrContainer.style.display = 'none';
            }
        }

        // Inicializar todo al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            toggleDelivery();

            // Escuchar el cambio de método de pago para el QR
            const paymentSelect = document.getElementById('payment_method');
            paymentSelect.addEventListener('change', toggleQr);
            toggleQr(); // Ejecutar por si viene seleccionado por defecto
        });
    </script>
@endsection
