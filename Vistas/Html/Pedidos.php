<?php
require_once __DIR__ . "/../Controlador/PedidoControlador.php";
$controlador = new PedidoControlador();
$pedidos = $controlador->listarPedidos();
?>
<h1>Pedidos</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Mesa</th>
        <th>Total</th>
        <th>Estado</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($pedidos as $p): ?>
    <tr>
        <td><?= $p["id"] ?></td>
        <td><?= $p["idMesa"] ?></td>
        <td><?= $p["total"] ?></td>
        <td><?= $p["estado"] ?></td>
        <td><?= $p["fecha"] ?></td>
        <td>
            <a href="verPedido.php?id=<?= $p['id'] ?>">Ver detalle</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
