<?php
// 1. Activamos el tipado para php 8.x

declare(strict_types=1);
// Verificamos si los datos llegan a través del metodo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2. Recibimos los datos del formulario
    $marca = $_POST['marca'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $anio = (int)($_POST['anio'] ?? 0);
    $repuesto = $_POST['repuesto'] ?? '';

    // 3. Validamos los datos recibidos
    if (empty($marca) || empty($modelo) || $anio <= 0 || empty($repuesto)) {
        echo "Por favor, complete todos los campos correctamente.";
        exit;
    }

    // 4. Procesamos la cotización (aquí puedes agregar tu lógica de negocio)
    // Por ejemplo, podrías calcular un precio basado en el repuesto seleccionado
    $precios = [
        'Pantalla' => 150,
        'Bateria' => 80,
        'Teclado' => 50,
        'Disco Duro' => 100,
        'Memoria RAM' => 70
    ];

    $precio = $precios[$repuesto] ?? 0;

    // 5. Mostramos el resultado de la cotización
    echo "<h2>Cotización para $marca $modelo ($anio)</h2>";
    echo "<p>Repuesto seleccionado: $repuesto</p>";
    echo "<p>Precio estimado: $$precio</p>";
} else {
    echo "Método no permitido. Por favor, envíe el formulario.";
}

?>