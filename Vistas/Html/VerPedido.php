<?php
require_once __DIR__ . "/../Controlador/PedidoControlador.php";
$control = new PedidoControlador();
$detalle = $control->verDetalle($_GET["id"]);
?>

<h1>Detalle del Pedido</h1>

<table border="1">
    <tr>
        <th>Plato</th>
        <th>Cantidad</th>
        <th>Precio</th>
    </tr>

    <?php foreach ($detalle as $d): ?>
    <tr>
        <td><?= $d["Nombre"] ?></td>
        <td><?= $d["cantidad"] ?></td>
        <td><?= $d["precio"] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

