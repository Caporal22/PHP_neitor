<?php include 'includes/header.php';

$carrito = ['Tablets', 'Smartphones', 'Tablets', 'Smartphones', 'Tablets'];

// Util para ver contenidos de un array
echo "<pre>"; // Revisar consultas de una bd
var_dump($carrito[1]);
var_dump($carrito);
echo "<pre>"; // Revisar arreglo

echo $carrito[2];
// Añade un elemento en el índice 5
$carrito[5] = 'Nuevo Producto..';

// Añade un elemento nuevo al final...
array_push($carrito, 'Audifonos');

// Añadir un elemento al inicio..
array_unshift($carrito, 'Mouse');

echo "<pre>"; // Revisar consultas de una bd
var_dump($carrito[1]);
var_dump($carrito);
echo "<pre>"; // Revisar arreglo

$clientes = array('Cliente 1', 'Cliente 2', 'Cliente 3');
echo "<pre>"; // Revisar consultas de una bd
var_dump($clientes);
echo "<pre>"; // Revisar arreglo

echo $clientes[2];

include 'includes/footer.php';