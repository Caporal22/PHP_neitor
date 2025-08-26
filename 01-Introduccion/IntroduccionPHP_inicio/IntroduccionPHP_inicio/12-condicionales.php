<?php include 'includes/header.php';

$autenticado = false;
$admin = true;

if ($autenticado || $admin) {
    echo "Usuario autenticado correctamente";
} else{
    echo "Usuario no autenticado... inicia sesión";
}

// If anidados
$cliente = [
    'nombre' => 'Daniel',
    'saldo' => 200,
    'informacion' => [
        'tipo' => 'Premium'
    ]
];

echo '<br>';
if (empty(!$cliente)){
    echo "No hay usuarios registrados";
    echo '<br>';
    if ($cliente['saldo'] > 0 ){
        echo "Saldo del cliente esta dispobible";
    } else {
        echo "No hay saldo";
    }
}

// else if
if($cliente['saldo'] > 0){
    echo "El cliente tiene saldo";
} elseif ($cliente['informacion']['tipo'] == 'Premium') {
    echo "El cliente es premium";
} else {
    echo "No hay cliente registrado o no hay saldo";
}

// Switch
$tecnologia = "php";
switch ($tecnologia) {
    case 'php':
        echo "PHP, un excelente lenguaje";
        break;
    default:
        echo "Algún lenguaje que no se cual es...";
        break;
}

include 'includes/footer.php';