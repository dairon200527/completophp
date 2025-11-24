<?php
require_once __DIR__ . "/../../Controlador/ReservasControlador.php";
$control = new ReservasControlador();

$mensaje = "";

// Registrar nueva reserva
if (isset($_POST['registrar'])) {
    $id_mesa = intval($_POST['id_mesa']);
    $id_usuario = intval($_POST['id_usuario']);
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    if ($control->registrarReserva($id_mesa, $id_usuario, $fecha, $hora)) {
        $mensaje = "✅ Reserva registrada correctamente.";
    } else {
        $mensaje = "❌ Error al registrar la reserva.";
    }
}

// Actualizar estado de reserva
if (isset($_POST['actualizar_estado'])) {
    $id_reserva = intval($_POST['id_reserva']);
    $estado = $_POST['estado'];

    if ($control->actualizarEstadoReserva($id_reserva, $estado)) {
        $mensaje = "✅ Estado actualizado correctamente.";
    } else {
        $mensaje = "❌ Error al actualizar estado.";
    }
}

// Consultar reservas
$reservas = $control->consultarReservas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Reservas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f3f7;
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            width: 50%;
            margin-left: auto;
            margin-right: auto;
        }
        input, select, button {
            display: block;
            margin: 10px auto;
            padding: 8px;
            width: 90%;
        }
        button {
            background: #ff7f50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #ff6333;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #ff7f50;
            color: white;
        }
        tr:hover {
            background: #f0f0f0;
        }
        .mensaje {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<h1>📅 Módulo de Reservas</h1>

<?php if($mensaje != ""): ?>
    <p class="mensaje"><?= $mensaje ?></p>
<?php endif; ?>

<!-- Registrar nueva reserva -->
<form method="POST">
    <h3>Registrar Reserva</h3>
    <input type="number" name="id_mesa" placeholder="ID Mesa" required>
    <input type="number" name="id_usuario" placeholder="ID Usuario" required>
    <input type="date" name="fecha" required>
    <input type="time" name="hora" required>
    <button type="submit" name="registrar">Registrar Reserva</button>
</form>

<!-- Actualizar estado -->
<form method="POST">
    <h3>Actualizar Estado de Reserva</h3>
    <input type="number" name="id_reserva" placeholder="ID Reserva" required>
    <select name="estado" required>
        <option value="pendiente">Pendiente</option>
        <option value="confirmada">Confirmada</option>
        <option value="cancelada">Cancelada</option>
    </select>
    <button type="submit" name="actualizar_estado">Actualizar Estado</button>
</form>

<!-- Listado de reservas -->
<h3 style="text-align:center;">Listado de Reservas</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Mesa</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Estado</th>
    </tr>
    <?php if (!empty($reservas)) : ?>
        <?php foreach ($reservas as $r) : ?>
            <tr>
                <td><?= $r['id_reserva'] ?></td>
                <td><?= $r['usuario'] ?></td>
                <td><?= $r['numero_mesa'] ?></td>
                <td><?= $r['fecha'] ?></td>
                <td><?= $r['hora'] ?></td>
                <td><?= $r['estado'] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6">No hay reservas registradas.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
