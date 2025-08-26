<?php include 'includes/header.php';

$cliente = array(
    'nombre' => 'Juan',
    'saldo' => 200,
    'informacion' => array(
        'tipo'=> 'premium',
        'disponibilidad'=> 100
    )
);
echo '<pre>';
print_r($cliente);
echo '</pre>';

//echo $cliente['nombre'];
//echo $cliente['informacion']['disponibilidad'];
$cliente['codigo'] = 123456789;

echo '<pre>';
print_r($cliente);
echo '</pre>';

include 'includes/footer.php';