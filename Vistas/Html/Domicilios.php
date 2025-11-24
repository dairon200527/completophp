<?php
require_once __DIR__ . "/../Controlador/DomicilioControlador.php";
$control = new DomicilioControlador();
$domicilios = $control->verDomicilios();
?>

<h1>Domicilios</h1>

<table border="1">
    <tr>
        <th>ID Pedido</th>
        <th>Dirección</th>
        <th>Contacto</th>
        <th>Total</th>
        <th>Estado Entrega</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($domicilios as $d): ?>
    <tr>
        <td><?= $d["idPedido"] ?></td>
        <td><?= $d["direccion"] ?></td>
        <td><?= $d["contacto"] ?></td>
        <td><?= $d["total"] ?></td>
        <td><?= $d["estadoEntrega"] ?></td>
        <td>
            <form method="POST" action="../Controlador/DomicilioControlador.php">
                <input type="hidden" name="idPedido" value="<?= $d['idPedido'] ?>">
                <button name="accion" value="confirmar">Confirmar entrega</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>
