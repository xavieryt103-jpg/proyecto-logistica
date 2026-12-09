<?php
// 1. Datos de conexión, leídos de las variables de entorno del contenedor
$host      = getenv('DB_HOST');
$puerto    = (int) getenv('DB_PORT');
$baseDatos = getenv('DB_NAME');
$usuario   = getenv('DB_USER');
$clave     = getenv('DB_PASSWORD');

// 2. Conexión y consulta a MySQL
try {
    $conexion = new mysqli($host, $usuario, $clave, $baseDatos, $puerto);
    $conexion->set_charset('utf8mb4');
    $resultado = $conexion->query(
        'SELECT codigo, cliente, origen, destino, peso, costo, estado, fecha_envio
         FROM envios ORDER BY id'
    );
    $envios = $resultado->fetch_all(MYSQLI_ASSOC);
    $conexion->close();
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    exit('No se pudo conectar con la base de datos: ' . htmlspecialchars($error->getMessage()));
}

// 3. Conteo de envíos por estado
$total = count($envios);
$entregados = 0;
$enTransito = 0;
$pendientes = 0;

foreach ($envios as $envio) {
    if ($envio['estado'] === 'Entregado') {
        $entregados++;
    } elseif ($envio['estado'] === 'En tránsito') {
        $enTransito++;
    } elseif ($envio['estado'] === 'Pendiente') {
        $pendientes++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de envíos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; }
        header { background: #0b3d91; color: white; padding: 24px; }
        main { padding: 24px; }
        .tarjetas { display: flex; gap: 16px; margin-bottom: 24px; }
        .tarjeta { background: white; padding: 16px 24px; border-radius: 8px; }
        .tarjeta strong { display: block; font-size: 28px; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #0b3d91; color: white; }
    </style>
</head>
<body>
    <header>
        <h1>Logística Integral Perú</h1>
        <p>Sistema de gestión de envíos</p>
    </header>
    <main>
        <div class="tarjetas">
            <div class="tarjeta">Total <strong><?= $total ?></strong></div>
            <div class="tarjeta">Entregados <strong><?= $entregados ?></strong></div>
            <div class="tarjeta">En tránsito <strong><?= $enTransito ?></strong></div>
            <div class="tarjeta">Pendientes <strong><?= $pendientes ?></strong></div>
        </div>

        <h2>Consulta de envíos</h2>
        <table>
            <tr>
                <th>Código</th>
                <th>Cliente</th>
                <th>Origen</th>
                <th>Destino</th>
                <th>Peso (kg)</th>
                <th>Costo (S/)</th>
                <th>Estado</th>
                <th>Fecha</th>
            </tr>
            <?php foreach ($envios as $envio): ?>
            <tr>
                <td><?= htmlspecialchars($envio['codigo']) ?></td>
                <td><?= htmlspecialchars($envio['cliente']) ?></td>
                <td><?= htmlspecialchars($envio['origen']) ?></td>
                <td><?= htmlspecialchars($envio['destino']) ?></td>
                <td><?= htmlspecialchars($envio['peso']) ?></td>
                <td><?= htmlspecialchars($envio['costo']) ?></td>
                <td><?= htmlspecialchars($envio['estado']) ?></td>
                <td><?= htmlspecialchars($envio['fecha_envio']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><a href="index.html">Volver al inicio.</a></p>
    </main>
</body>
</html>
