<section class="mt-10 bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold mb-1">🎂 Personalización de torta</h2>
    <p class="text-sm text-gray-600 mb-4">Diseña tu torta a tu gusto y pídela por WhatsApp.</p>

    <div class="grid gap-6 md:grid-cols-2">
        {{-- Formulario --}}
        <div class="grid gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Tamaño</label>
                <select id="tc-size" class="w-full border rounded p-2">
                    <option>Pequeña (8 porciones)</option>
                    <option>Mediana (15 porciones)</option>
                    <option>Grande (25 porciones)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Sabor del bizcocho</label>
                <select id="tc-flavor" class="w-full border rounded p-2">
                    <option>Chocolate</option>
                    <option>Vainilla</option>
                    <option>Naranja</option>
                    <option>Red velvet</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Relleno</label>
                <select id="tc-filling" class="w-full border rounded p-2">
                    <option>Manjar blanco</option>
                    <option>Crema de chocolate</option>
                    <option>Crema chantilly</option>
                    <option>Fruta</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Cobertura</label>
                <select id="tc-frosting" class="w-full border rounded p-2">
                    <option>Blanca</option>
                    <option>Chocolate</option>
                    <option>Rosada</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Fecha de entrega</label>
                <input type="date" id="tc-date" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Mensaje en la torta</label>
                <input type="text" id="tc-message" maxlength="30" placeholder="Ej: Feliz cumpleaños María" class="w-full border rounded p-2">
            </div>
               <div>
                <label class="block text-sm font-semibold mb-2">Elige un diseño de ejemplo (opcional)</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['cumpleanos', 'boda', 'infantil'] as $d)
                        <label class="cursor-pointer">
                            <input type="radio" name="tc-design" value="{{ $d }}" class="peer sr-only">
                            <img src="{{ asset('images/tortas/' . $d . '.png') }}" alt="{{ $d }}"
                                 class="rounded border-2 border-transparent peer-checked:border-amber-600">
                            <span class="block text-xs text-center capitalize">{{ $d }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Detalles adicionales</label>
                <textarea id="tc-notes" rows="3" placeholder="Colores, tema, decoración, alergias..." class="w-full border rounded p-2"></textarea>
            </div>
        </div>

        {{-- Vista previa --}}
        <div class="bg-amber-50 rounded-lg p-4 flex flex-col items-center justify-center">
            <p class="text-sm font-semibold text-amber-800 mb-2">Así se vería (referencial)</p>

            <svg id="tc-preview" viewBox="0 0 300 240" class="w-full max-w-sm">
                <ellipse cx="150" cy="210" rx="130" ry="16" fill="#e7ddd0"/>
                <g id="tc-cake" style="transform-origin:150px 210px; transition: transform .3s">
                    <rect id="tc-layer1" x="55" y="140" width="190" height="62" fill="#5b3a29"/>
                    <ellipse id="tc-layer1b" cx="150" cy="202" rx="95" ry="16" fill="#5b3a29"/>
                    <rect id="tc-fill" x="55" y="128" width="190" height="14" fill="#c98f4f"/>
                    <rect id="tc-layer2" x="55" y="80" width="190" height="50" fill="#5b3a29"/>
                    <ellipse id="tc-top" cx="150" cy="80" rx="95" ry="22" fill="#ffffff" stroke="#e7ddd0"/>
                    <text id="tc-text" x="150" y="86" text-anchor="middle" font-size="15" font-weight="700"
                          font-family="Georgia, serif" fill="#7c2d12"></text>
                </g>
            </svg>

            <p id="tc-summary" class="text-xs text-gray-600 text-center mt-2"></p>
            <p class="text-xs text-gray-400 text-center mt-1">La decoración final puede variar un poco.</p>
        </div>
    </div>
 <div>
    <label class="block text-sm font-semibold mb-1">Foto de referencia (opcional)</label>
    <input type="file" id="tc-photo" accept="image/*" class="w-full border rounded p-2">
    <p class="text-xs text-gray-500 mt-1">Después de pulsar el botón, adjunta esta foto en el chat de WhatsApp.</p>
</div>
    <button type="button" onclick="enviarTortaWhatsApp()"
            class="mt-6 w-full bg-amber-600 text-white rounded py-2 hover:bg-amber-700 transition">
        Pedir por WhatsApp
    </button>
</section>

<script>
(function () {
    const $ = id => document.getElementById(id);

    const sabor = { 'Chocolate': '#5b3a29', 'Vainilla': '#f3e2b3', 'Naranja': '#f4a340', 'Red velvet': '#b3202f' };
    const relleno = { 'Manjar blanco': '#c98f4f', 'Crema de chocolate': '#3b2418', 'Crema chantilly': '#fffaf0', 'Fruta': '#e0556b' };
    const cobertura = { 'Blanca': '#ffffff', 'Chocolate': '#6b4226', 'Rosada': '#f9c5d1' };
    const escala = { 'Pequeña (8 porciones)': 0.72, 'Mediana (15 porciones)': 0.86, 'Grande (25 porciones)': 1 };

    function actualizar() {
        const s = sabor[$('tc-flavor').value];
        const c = cobertura[$('tc-frosting').value];

        ['tc-layer1', 'tc-layer1b', 'tc-layer2'].forEach(id => $(id).setAttribute('fill', s));
        $('tc-fill').setAttribute('fill', relleno[$('tc-filling').value]);
        $('tc-top').setAttribute('fill', c);
        $('tc-cake').style.transform = 'scale(' + escala[$('tc-size').value] + ')';

        $('tc-text').setAttribute('fill', $('tc-frosting').value === 'Chocolate' ? '#fde68a' : '#7c2d12');
        const msg = $('tc-message').value.trim();
        $('tc-text').setAttribute('font-size', msg.length > 18 ? 10 : 15);
        $('tc-text').textContent = msg;

        $('tc-summary').textContent =
            $('tc-size').value + ' · ' + $('tc-flavor').value + ' · relleno de ' +
            $('tc-filling').value.toLowerCase() + ' · cobertura ' + $('tc-frosting').value.toLowerCase();
    }

    ['tc-size', 'tc-flavor', 'tc-filling', 'tc-frosting'].forEach(id => $(id).addEventListener('change', actualizar));
    $('tc-message').addEventListener('input', actualizar);
    actualizar();
})();

function enviarTortaWhatsApp() {
    const numero = '51917988728';
    const v = id => document.getElementById(id).value || '-';
    const diseno = document.querySelector('input[name="tc-design"]:checked');   // 👈 nueva

    const texto =
        'Hola, quiero una torta personalizada:\n' +
        '• Tamaño: ' + v('tc-size') + '\n' +
        '• Sabor: ' + v('tc-flavor') + '\n' +
        '• Relleno: ' + v('tc-filling') + '\n' +
        '• Cobertura: ' + v('tc-frosting') + '\n' +
        '• Mensaje: ' + v('tc-message') + '\n' +
        '• Diseño de ejemplo: ' + (diseno ? diseno.value : '-') + '\n' +        // 👈 nueva
        '• Fecha de entrega: ' + v('tc-date') + '\n' +
        '• Detalles: ' + v('tc-notes');

    window.open('https://wa.me/' + numero + '?text=' + encodeURIComponent(texto), '_blank');
}
</script>

