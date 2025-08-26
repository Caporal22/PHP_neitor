<?php include 'includes/header.php';

$clientes = array();
$clientes2 = array();
$clientes3 = array('Daniel', 'Alejandro', 'Sanchez');
$cliente = [
    'nombre' => 'Daniel',
    'apellido' => 'Ahumada',
    'saldo' => 10000,
];

// Empty - Revisa si un arreglo esta vacío
var_dump(empty($clientes));
var_dump(empty($clientes2));
var_dump(empty($clientes3));

// Isset - Revisar si un arreglo esta creado o una propiedad esta definida
echo "<br>";
var_dump( isset($clientes4));
echo "<br>";
var_dump( isset($clientes3));
echo "<br>";
var_dump( isset($clientes2));
echo "<br>";
var_dump( isset($clientes1));
echo "<br>";

// Isset - permite revisar si una propiedad de un arreglo asociativo, existe
var_dump(isset($cliente['nombre']));
var_dump(isset($cliente['codigo']));
var_dump(isset($cliente['codigo']));


include 'includes/footer.php';