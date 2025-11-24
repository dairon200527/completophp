<?php
require_once __DIR__ . "/../Modelo/Pedido.php";
require_once __DIR__ . "/../Modelo/Domicilio.php";

class PedidoControlador {

    private $pedido;
    private $domicilio;

    public function __construct() {
        $this->pedido = new Pedido();
        $this->domicilio = new Domicilio();
    }

    public function registrarPedido() {
        $idMesa = $_POST["mesa"];
        $platos = $_POST["platos"]; 
        $cantidades = $_POST["cantidades"];

        $total = 0;
        foreach ($platos as $index => $idPlato) {
            $precio = $_POST["precios"][$index];
            $cantidad = $cantidades[$index];
            $total += $precio * $cantidad;
        }

        // crear pedido
        $idPedido = $this->pedido->registrarPedido($idMesa, $total, "pendiente");

        // registrar cada detalle
        foreach ($platos as $index => $idPlato) {
            $precio = $_POST["precios"][$index];
            $cantidad = $cantidades[$index];
            $this->pedido->registrarDetalle($idPedido, $idPlato, $cantidad, $precio);
        }

        // si es domicilio
        if (!empty($_POST["direccion"])) {
            $this->domicilio->registrarDomicilio(
                $idPedido,
                $_POST["direccion"],
                $_POST["contacto"]
            );
        }

        header("Location: ../Vista/pedidos.php");
    }

    public function listarPedidos() {
        return $this->pedido->obtenerPedidos();
    }

    public function cambiarEstado() {
        $id = $_POST["idPedido"];
        $estado = $_POST["estado"];
        $this->pedido->cambiarEstado($id, $estado);
        header("Location: ../Vista/pedidos.php");
    }

    public function verDetalle($idPedido) {
        return $this->pedido->obtenerDetalle($idPedido);
    }

    public function asignarMesa() {
        $idPedido = $_POST["idPedido"];
        $idMesa = $_POST["mesa"];
        $this->pedido->asignarMesa($idPedido, $idMesa);
        header("Location: ../Vista/pedidos.php");
    }
}
