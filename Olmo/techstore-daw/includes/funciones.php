<?php
// TODO (UT3): Función con parámetro por defecto ($iva = 0.21) que devuelva el precio con IVA
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return $precio + ($precio * $iva);
}

// TODO (UT3): Función con paso por referencia (&$carrito) para añadir/modificar unidades.
// Debe lanzar una Exception si $cantidad <= 0 o si supera el $stockMax disponible.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax, $nuevacantidad) {
    $nuevacantidad = 0;
    if ($nuevacantidad > 0 && $stockMax > ($nuevacantidad + $cantidad)){
       return $cantidad += $nuevacantidad;
    }
    if($cantidad <= 0 || $cantidad > $stockMax){
        throw new Exception("Error Processing Request", 1);
    }
}

// TODO (UT3): Función que reciba una función callback como argumento para calcular totales o aplicar descuentos
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento) {
    
    $callbackDescuento($precio);
}