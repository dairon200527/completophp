<?php
require_once __DIR__ . "/../Modelo/Domicilio.php";

class DomicilioControlador {

    private $domicilio;

    public function __construct() {
        $this->domicilio = new Domicilio();
    }

    public function verDomicilios() {
        return $this->domicilio->obtenerDomicilios();
    }

    public function actualizarEntrega() {
        $idPedido = $_POST["idPedido"];
        $direccion = $_POST["direccion"];
        $contacto = $_POST["contacto"];

        $this->domicilio->actualizarEntrega($idPedido, $direccion, $contacto);
        header("Location: ../Vista/domicilios.php");
    }

    public function confirmarEntrega() {
        $idPedido = $_POST["idPedido"];
        $this->domicilio->confirmarEntrega($idPedido);
        header("Location: ../Vista/domicilios.php");
    }
}
