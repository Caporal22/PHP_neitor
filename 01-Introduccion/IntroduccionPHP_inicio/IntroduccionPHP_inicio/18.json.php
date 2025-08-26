<?php include 'includes/header.php';


$productos = [
    [
        'nombre' => 'Computadora',
        'precio' => 500,
        'disponible' => true
    ],
    [
        'nombre' => 'Monitor',
        'precio' => 1000,
        'disponible' => false
    ],
    [
        'nombre' => 'Tablet',
        'precio' => 250,
        'disponible' => true
    ]
];

echo "<pre>";
var_dump($productos);
$json = json_encode($productos, JSON_PRETTY_PRINT);
$json_array = json_decode($json, true);
var_dump($json);
echo "<br>";
var_dump($json_array);
echo "<br>";
echo "</pre>";



include 'includes/footer.php';