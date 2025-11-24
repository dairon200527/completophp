<?php
require_once __DIR__ . "/../Config/Database.php";

class Pedido {

    public function registrarPedido($idMesa, $total, $estado) {
        $pdo = Database::connect();
        $sql = "INSERT INTO pedidos (idMesa, total, estado, fecha) VALUES (?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idMesa, $total, $estado]);
        return $pdo->lastInsertId();
    }

    public function registrarDetalle($idPedido, $idPlato, $cantidad, $precio) {
        $pdo = Database::connect();
        $sql = "INSERT INTO pedido_detalle (idPedido, idPlato, cantidad, precio) 
                VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idPedido, $idPlato, $cantidad, $precio]);
    }

    public function obtenerPedidos() {
        $pdo = Database::connect();
        $sql = "SELECT * FROM pedidos ORDER BY fecha DESC";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorFecha($fecha) {
        $pdo = Database::connect();
        $sql = "SELECT * FROM pedidos WHERE DATE(fecha) = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cambiarEstado($idPedido, $estado) {
        $pdo = Database::connect();
        $sql = "UPDATE pedidos SET estado = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$estado, $idPedido]);
    }

    public function obtenerDetalle($idPedido) {
        $pdo = Database::connect();
        $sql = "SELECT d.*, p.Nombre 
                FROM pedido_detalle d 
                INNER JOIN plato p ON d.idPlato = p.id 
                WHERE idPedido = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idPedido]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asignarMesa($idPedido, $idMesa) {
        $pdo = Database::connect();
        $sql = "UPDATE pedidos SET idMesa = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$idMesa, $idPedido]);
    }
}
