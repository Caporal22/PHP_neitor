<?php include 'includes/header.php';

$nombreCliente = "Danielini Caporal";

// Conocer extensión de un String
echo strlen($nombreCliente); // Extensión de un string
var_dump($nombreCliente); // Para revistar formularios para verificación que no este en blanco o pase la cantidad
echo "<br>";

// Eliminar espacios en blanco
$texto = trim($nombreCliente);
echo $texto;
strlen($texto);
echo "<br>";
echo $texto;


// Convertirlo en Mayúsculas
echo "<br>";
echo strtoupper($nombreCliente);

// Convertirlo en minusculas
echo "<br>";
echo strtolower($nombreCliente);

echo "<br>";

// Comparación de correos
$email = "correo@correo.com";
$email2 = "Correo@correo.com";
var_dump(strtolower($email) === strtolower($email2));

echo "<br>";
echo str_replace('Danielini', 'D', $nombreCliente);

// Revisar si un string existe o no
echo "<br>";
echo strpos($nombreCliente, 'Danielini');

$tipoCliente = "Premium";
echo "<br>";
echo "El cliente " . $nombreCliente . " es " . $tipoCliente;
echo "<br>";
echo "El cliente {$nombreCliente} es " . $tipoCliente;


include 'includes/footer.php';