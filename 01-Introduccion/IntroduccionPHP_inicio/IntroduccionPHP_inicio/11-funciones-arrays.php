<?php include 'includes/header.php';

// in_array - Buscar elementos en un arreglo
$carrito = [
    'Tablet', 'Television', 'Computadora'
];

var_dump(in_array('Tablet', $carrito));
var_dump(in_array('Audifonos', $carrito));

// Ordenar elementos de un arreglo
$numeros = array(1,2,5,3,7,6,4);
sort($numeros); // de menor a mayor
rsort($numeros); // de mayor a menor

echo '<pre>';
var_dump($numeros);
echo '<pre>';

// Ordenar arreglo asociativo
$cliente = array(
    'saldo' => 300,
    'tipo' => 'Premium',
    'nombre' => 'Daniel'
);

asort($cliente); // Ordena por valores (orden alfabetico)
arsort($cliente); // Ordena por valores (z primero)
ksort($cliente); // Ordenar por llaves (orden alfabetico a-z)
krsort($cliente); // Ordenar por llaves (orden alfabetico z-a)

echo '<pre>';
var_dump($cliente);
echo '<pre>';

include 'includes/footer.php';