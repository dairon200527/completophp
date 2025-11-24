<?php
require_once __DIR__ . "/../Config/Database.php";

class Domicilio {

    public function registrarDomicilio($idPedido, $direccion, $contacto) {
        $pdo = Database::connect();
        $sql = "INSERT INTO domicilios (idPedido, direccion, contacto, estadoEntrega)
                VALUES (?, ?, ?, 'pendiente')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idPedido, $direccion, $contacto]);
    }

    public function obtenerDomicilios() {
        $pdo = Database::connect();
        $sql = "SELECT d.*, p.total, p.estado 
                FROM domicilios d
                INNER JOIN pedidos p ON d.idPedido = p.id
                ORDER BY p.fecha DESC";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarEntrega($idPedido, $direccion, $contacto) {
        $pdo = Database::connect();
        $sql = "UPDATE domicilios 
                SET direccion = ?, contacto = ?
                WHERE idPedido = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$direccion, $contacto, $idPedido]);
    }

    public function confirmarEntrega($idPedido) {
        $pdo = Database::connect();
        $sql = "UPDATE domicilios SET estadoEntrega = 'entregado' WHERE idPedido = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$idPedido]);
    }
}
