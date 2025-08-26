<?php include 'includes/header.php';

$clientes = array('Daniel', 'Alejandro', 'Javier');

foreach ($clientes as $cliente) {
    echo $cliente . "<br>";
}

//echo count($clientes);
//echo sizeof($clientes);

$cliente = array(
    'nombre' => 'Daniel',
    'saldo' => 200,
    'tipo' => 'Premium'
);

echo "<br>";
foreach ($cliente as $key => $valor) {
    echo $key . " - " . $valor . "<br>";
}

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

//foreach ($productos as $producto) {
//    echo "<pre>";
//    var_dump($producto);
//    echo "</pre>";
//}
echo "<br>";
foreach ($productos as $producto) { ?>
    <li>
        <p>Producto: <?php echo $producto['nombre']; ?> </p>
        <p>Precio: <?php echo "$" . $producto['precio']; ?> </p>
        <p><?php echo ($producto['disponible']) ? 'Disponible' : 'No disponible'  ?></p>
        <?php
//        if ($producto['disponible']) {
//            echo "<p>Disponible</p>";
//        } else {
//            echo "<p>No Disponible</p>";
//        }
//        ?>
    </li>
<?php
    echo "<pre>";
    var_dump($producto);
    echo "</pre>";
}

include 'includes/footer.php';